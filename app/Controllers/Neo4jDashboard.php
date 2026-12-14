<?php

namespace App\Controllers;

use App\Libraries\Neo4jConnection;

class Neo4jDashboard extends BaseController
{
    private string $lastCypher = '';
    
    private function queryRows($cypher)
    {
        $this->lastCypher = $cypher;
        $client = Neo4jConnection::connect();
        $result = $client->run($cypher);

        $rows = [];

        foreach ($result as $record) {
            $row = [];

            foreach ($record->keys() as $key) {
                $row[$key] = $this->normalize(
                    $record->get($key)
                );
            }

            $rows[] = $row;
        }

        return $rows;
    }

    private function normalize($value)
    {
        if (is_array($value)) {
            $output = [];

            foreach ($value as $key => $item) {
                $output[$key] = $this->normalize($item);
            }

            return $output;
        }

        if (is_object($value)) {
            if (method_exists($value, 'toInt')) {
                return $value->toInt();
            }

            if ($value instanceof \JsonSerializable) {
                return $this->normalize(
                    $value->jsonSerialize()
                );
            }
        }

        return $value;
    }

    private function apiResponse($callback, $includeQuery = false)
    {
        try {
            $data = $callback();

            $responseData = $includeQuery
                ? [
                    'query' => $this->lastCypher ?? '',
                    'rows' => $data
                ]
                : $data;

            return $this->response->setJSON([
                'success' => true,
                'data' => $responseData
            ]);

        } catch (\Throwable $e) {

            log_message(
                'error',
                'Neo4j Dashboard: ' . $e->getMessage()
            );

            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    'success' => false,
                    'message' => 'Unable to retrieve Neo4j data.',
                    'error' => $e->getMessage()
                ]);
        }
    }

    public function index()
    {
        return view('neo4j_dashboard');
    }

    public function summary()
    {
        return $this->apiResponse(function () {

            $nodes = $this->queryRows(
                'MATCH (n)
                 RETURN count(n) AS total'
            );

            $relationships = $this->queryRows(
                'MATCH ()-[r]->()
                 RETURN count(r) AS total'
            );

            $labels = $this->queryRows(
                'MATCH (n)
                 UNWIND labels(n) AS label
                 RETURN label, count(*) AS total
                 ORDER BY total DESC'
            );

            $types = $this->queryRows(
                'MATCH ()-[r]->()
                 RETURN type(r) AS type, count(r) AS total
                 ORDER BY total DESC'
            );

            $attributes = $this->queryRows(
                'MATCH (n)
                 UNWIND keys(n) AS property
                 RETURN count(DISTINCT property) AS total'
            );

            return [
                'total_nodes' =>
                    $nodes[0]['total'] ?? 0,

                'total_relationships' =>
                    $relationships[0]['total'] ?? 0,

                'total_labels' =>
                    count($labels),

                'total_relationship_types' =>
                    count($types),

                'total_attributes' =>
                    $attributes[0]['total'] ?? 0,

                'labels' => $labels,
                'relationships' => $types
            ];
    });
    }

    public function products()
    {
        return $this->apiResponse(function () {

            return $this->queryRows(
                'MATCH (p:Produk)
                 RETURN elementId(p) AS id,
                        properties(p) AS properties
                 LIMIT 100'
            );
        });
    }

    public function sentiments()
    {
        return $this->apiResponse(function () {

            $statistics = $this->queryRows(
                'MATCH (u:Ulasan)-[:MEMILIKI_SENTIMEN]-(s:Sentimen)
                 RETURN properties(s) AS sentiment,
                        count(u) AS total
                 ORDER BY total DESC'
            );

            $reviews = $this->queryRows(
                'MATCH (u:Ulasan)
                 RETURN elementId(u) AS id,
                        properties(u) AS properties
                 LIMIT 50'
            );

            return [
                'statistics' => $statistics,
                'reviews' => $reviews
            ];
        });
    }

    public function recommendations()
    {
        return $this->apiResponse(function () {

            return $this->queryRows(
                'MATCH (p:Produk)-[r:JUGA_DIBELI]-(q:Produk)
                WHERE elementId(p) <> elementId(q)
                WITH p, q, count(r) AS strength
                RETURN properties(p) AS product,
                        properties(q) AS recommended,
                        strength
                ORDER BY strength DESC
                LIMIT 50'
            );
        });
    }

    public function graph()
    {
        return $this->apiResponse(function () {

            return $this->queryRows(
                'MATCH (a)-[r]-(b)
                WHERE elementId(a) <> elementId(b)
                RETURN elementId(a) AS source,
                        labels(a) AS source_labels,
                        properties(a) AS source_properties,
                        type(r) AS relationship,
                        elementId(b) AS target,
                        labels(b) AS target_labels,
                        properties(b) AS target_properties
                LIMIT 60'
            );

        });
    }

    
public function centrality()
    {
        return $this->apiResponse(function () {

            return $this->queryRows(
                'MATCH (p:Produk)-[:JUGA_DIBELI]-(q:Produk)
                WITH p, count(DISTINCT q) AS degree
                RETURN properties(p) AS product,
                        degree
                ORDER BY degree DESC
                LIMIT 20'
            );
        });
    }

    // Individual member analysis

    public function queryDelta1()
    {
        return $this->apiResponse(function () {
            return $this->queryRows(
                "MATCH (p:Produk)<-[:MENGULAS]-(u:Ulasan)<-[:MENULIS]-(pg:Pengguna)
                 OPTIONAL MATCH (u)-[:MEMILIKI_SENTIMEN]->(s:Sentimen)
                 WITH p,
                      avg(CASE WHEN pg:PelangganUmum OR u.verified = false
                          THEN u.overall END) AS rataRatingUmum,
                      count(CASE WHEN pg:PelangganUmum OR u.verified = false
                          THEN 1 END) AS jumlahUlasanUmum,
                      avg(CASE WHEN pg:PelangganTerverifikasi OR u.verified = true
                          THEN u.overall END) AS rataRatingTerverifikasi,
                      count(CASE WHEN (pg:PelangganTerverifikasi OR u.verified = true)
                          AND s.id = 'SENT-NEGATIF' THEN 1 END) AS jumlahNegatifTerverifikasi,
                      collect(CASE WHEN (pg:PelangganTerverifikasi OR u.verified = true)
                          AND s.id = 'SENT-NEGATIF' THEN u.summary END) AS ringkasanKeluhan
                 WHERE jumlahUlasanUmum > 0
                   AND rataRatingUmum >= 4.0
                   AND jumlahNegatifTerverifikasi > 0
                 RETURN p.asin AS ASIN,
                        p.title AS NamaProduk,
                        round(rataRatingUmum, 2) AS RataRatingPelangganUmum,
                        jumlahUlasanUmum AS TotalUlasanUmum,
                        round(rataRatingTerverifikasi, 2) AS RataRatingTerverifikasi,
                        jumlahNegatifTerverifikasi AS TotalSentimenNegatifTerverifikasi,
                        ringkasanKeluhan[0..5] AS ContohRingkasanKeluhan
                 ORDER BY (rataRatingUmum - rataRatingTerverifikasi) DESC"
            );
        }, true);
    }

    public function queryDelta2()
    {
        return $this->apiResponse(function () {
            return $this->queryRows(
                "MATCH (k:SubKategori)<-[:TERMASUK_DALAM]-(p:Produk)
                 OPTIONAL MATCH (p)<-[:MENGULAS]-(u:Ulasan)-[:MEMILIKI_SENTIMEN]->(s:Sentimen)
                 WITH k, p,
                      count(u) AS totalUlasan,
                      count(CASE WHEN s.id = 'SENT-POSITIF' THEN 1 END) AS ulasanPositif
                 WITH k, p, totalUlasan, ulasanPositif,
                      CASE WHEN totalUlasan > 0
                      THEN round((toFloat(ulasanPositif) / totalUlasan) * 100, 1)
                      ELSE 0.0 END AS persenPositif
                 ORDER BY k.nama ASC, persenPositif DESC, ulasanPositif DESC, p.rank ASC
                 WITH k, collect({
                     asin: p.asin,
                     namaProduk: p.title,
                     peringkat: p.rank,
                     totalUlasan: totalUlasan,
                     ulasanPositif: ulasanPositif,
                     persentasePositif: persenPositif + '%'
                 }) AS daftarProduk
                 RETURN k.nama AS SubKategori,
                        daftarProduk[0..2] AS RekomendasiUnggulan"
            );
        }, true);
    }

    public function queryRifat1()
    {
        return $this->apiResponse(function () {
            return $this->queryRows(
                "MATCH (pAsal:Produk)-[:JUGA_DIBELI]->(pTerkait:Produk)
                 OPTIONAL MATCH (pAsal)-[:BERMEREK]->(m1:Merek)
                 OPTIONAL MATCH (pTerkait)-[:BERMEREK]->(m2:Merek)
                 OPTIONAL MATCH (pAsal)-[:MEMILIKI_VARIAN]->(v1:Varian)
                 OPTIONAL MATCH (pTerkait)-[:MEMILIKI_VARIAN]->(v2:Varian)
                 RETURN pAsal.asin AS ASINProdukAsal,
                        pAsal.title AS ProdukAsal,
                        collect(DISTINCT m1.nama) AS MerekProdukAsal,
                        collect(DISTINCT properties(v1)) AS VarianProdukAsal,
                        pTerkait.asin AS ASINProdukTerkait,
                        pTerkait.title AS ProdukTerkait,
                        collect(DISTINCT m2.nama) AS MerekProdukTerkait,
                        collect(DISTINCT properties(v2)) AS VarianProdukTerkait
                 LIMIT 100"
            );
        }, true);
    }

    public function queryRifat2()
    {
        return $this->apiResponse(function () {
            return $this->queryRows(
                "MATCH (c:PelangganTerverifikasi)-[:MENULIS]->(u:Ulasan)
                 WITH c, count(u) AS jumlahUlasan
                 ORDER BY jumlahUlasan DESC
                 LIMIT 10
                 MATCH (c)-[:MENULIS]->(u:Ulasan)-[:MENGULAS]->(p:Produk)-[:BERMEREK]->(m:Merek)
                 MATCH (u)-[:MEMILIKI_SENTIMEN]->(s:Sentimen)
                 RETURN properties(c) AS Pelanggan,
                        jumlahUlasan AS TotalUlasan,
                        properties(u) AS Ulasan,
                        properties(p) AS Produk,
                        properties(m) AS Merek,
                        properties(s) AS Sentimen
                 ORDER BY TotalUlasan DESC
                 LIMIT 100"
            );
        }, true);
    }

    public function queryMayandra1()
    {
        return $this->apiResponse(function () {
            return $this->queryRows(
                "MATCH (u:Pengguna)-[b:MEMBELI]->(p:Produk)-[:BERMEREK]->(m:Merek),
                       (p)-[:TERMASUK_DALAM]->(k:SubKategori)
                 WITH u, k, m, count(b) AS jumlahPembelianMerek
                 WITH u, k,
                      collect({
                          merek: m,
                          jumlahPembelian: jumlahPembelianMerek
                      }) AS dataMerek,
                      sum(jumlahPembelianMerek) AS totalPembelian
                 UNWIND dataMerek AS item
                 WITH u, k, item.merek AS merek,
                      item.jumlahPembelian AS jumlahPembelianMerek,
                      totalPembelian
                 RETURN u.reviewerID AS IDPelanggan,
                        u.reviewerName AS NamaPelanggan,
                        k.nama AS Kategori,
                        merek.nama AS NamaMerek,
                        jumlahPembelianMerek AS JumlahPembelianMerek,
                        totalPembelian AS TotalPembelianKategori,
                        round(100.0 * jumlahPembelianMerek / totalPembelian, 2)
                            AS PersentaseLoyalitas
                 ORDER BY PersentaseLoyalitas DESC
                 LIMIT 100"
            );
        }, true);
    }

    public function queryMayandra2()
    {
        return $this->apiResponse(function () {
            return $this->queryRows(
                "MATCH (u:Pengguna)-[b:MEMBELI]->(p:Produk)
                 MATCH (p)-[:BERMEREK]->(m:Merek)
                 MATCH (p)-[:TERMASUK_DALAM]->(k:SubKategori)
                 WITH
                     CASE
                         WHEN u:PelangganTerverifikasi OR b.verified = true
                         THEN 'Verified Customers'
                         ELSE 'General Customers'
                     END AS customerType,
                     k.nama AS subCategory,
                     m.nama AS brand,
                     count(b) AS totalPurchases,
                     count(DISTINCT u) AS totalCustomers,
                     count(DISTINCT p) AS totalProducts
                 RETURN customerType AS CustomerType,
                        subCategory AS SubCategory,
                        brand AS Brand,
                        totalPurchases AS TotalPurchases,
                        totalCustomers AS TotalCustomers,
                        totalProducts AS TotalProducts
                 ORDER BY SubCategory ASC, CustomerType ASC, TotalPurchases DESC
                 LIMIT 100"
            );
        }, true);
    }

    public function queryHidayah1()
    {
        return $this->apiResponse(function () {
            return $this->queryRows(
                "MATCH (p:Produk)-[:BERMEREK]->(m:Merek),
                       (p)-[:TERMASUK_DALAM]->(k:Kategori)
                 OPTIONAL MATCH (u:Pengguna)-[b:MEMBELI]->(p)
                 RETURN k.nama AS Kategori,
                        m.nama AS Merek,
                        count(DISTINCT p) AS JumlahProduk,
                        count(b) AS JumlahPembelianTercatat,
                        sum(CASE WHEN b.verified = true THEN 1 ELSE 0 END)
                            AS JumlahPembelianTerverifikasi
                 ORDER BY Kategori ASC, JumlahPembelianTercatat DESC"
            );
        }, true);
    }

    public function queryHidayah2()
    {
        return $this->apiResponse(function () {
            return $this->queryRows(
                "MATCH (p1:Produk)-[:JUGA_DIBELI]->(p2:Produk)
                 MATCH (p1)-[:BERMEREK]->(m1:Merek)
                 MATCH (p2)-[:BERMEREK]->(m2:Merek)
                 MATCH (p1)-[:TERMASUK_DALAM]->(k1:Kategori)
                 MATCH (p2)-[:TERMASUK_DALAM]->(k2:Kategori)
                 WHERE m1.nama <> m2.nama
                 RETURN p1.title AS ProdukAwal,
                        m1.nama AS MerekProdukAwal,
                        k1.nama AS KategoriProdukAwal,
                        p2.title AS ProdukTerkait,
                        m2.nama AS MerekProdukTerkait,
                        k2.nama AS KategoriProdukTerkait
                 LIMIT 100"
            );
        }, true);
    }


}
