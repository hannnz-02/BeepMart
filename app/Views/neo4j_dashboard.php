<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Neo4j Analytics - BeepMart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background: #f5f7f5;
            color: #252c28;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #286b52;
        }

        .navbar-brand {
            color: white;
            font-weight: bold;
            font-size: 23px;
        }

        .navbar-brand:hover {
            color: white;
        }

        .dashboard-header {
            background: #e6f1e9;
            padding: 35px;
            border-radius: 18px;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 14px;
            border: none;
            height: 100%;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .stat-card h2 {
            color: #286b52;
            font-weight: bold;
        }

        .section-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .section-title {
            font-weight: bold;
            margin-bottom: 20px;
        }

        .btn-green {
            background: #286b52;
            color: white;
        }

        .btn-green:hover {
            background: #1d503d;
            color: white;
        }

        .table thead {
            background: #e6f1e9;
        }

        .loading {
            color: #888;
            padding: 15px;
        }

        .error {
            color: #dc3545;
        }

        .badge-green {
            background: #d9eee1;
            color: #286b52;
        }

        canvas {
            max-height: 350px;
        }

        pre {
            white-space: pre-wrap;
            word-break: break-word;
            font-size: 12px;
            background: #f5f7f5;
            padding: 12px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url('/') ?>">BeepMart.</a>

        <div class="ms-auto">
            <a href="<?= base_url('/') ?>" class="btn btn-outline-light btn-sm">
                Kembali ke Beranda
            </a>
        </div>
    </div>
</nav>

<div class="container py-5">

    <div class="dashboard-header mb-4">
        <span class="badge badge-green mb-2">NEO4J DATABASE ANALYTICS</span>

        <h1 class="fw-bold">Graph Analytics Dashboard</h1>

        <p class="text-secondary mb-0">
            Visualisasi data produk, ulasan pelanggan, sentimen,
            rekomendasi, dan analisis hubungan graf BeepMart.
        </p>

        <button class="btn btn-green mt-3" onclick="loadAll()">
            ↻ Refresh Dashboard
        </button>
    </div>

    <!-- DATABASE OVERVIEW -->

    <h4 class="section-title">Database Overview</h4>

    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="stat-card">
                <p class="text-secondary mb-1">Total Nodes</p>
                <h2 id="totalNodes">-</h2>
                <small class="text-secondary">Graph entities</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <p class="text-secondary mb-1">Relationships</p>
                <h2 id="totalRelationships">-</h2>
                <small class="text-secondary">Graph connections</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <p class="text-secondary mb-1">Node Labels</p>
                <h2 id="totalLabels">-</h2>
                <small class="text-secondary">Entity categories</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <p class="text-secondary mb-1">Relationship Types</p>
                <h2 id="totalTypes">-</h2>
                <small class="text-secondary">Connection types</small>
            </div>
        </div>

    </div>

    <!-- LABELS AND RELATIONSHIPS -->

    <div class="row g-4">

        <div class="col-lg-6">
            <div class="section-card">
                <h5 class="section-title">Node Distribution</h5>
                <canvas id="labelChart"></canvas>
                <div id="labelTable" class="mt-3"></div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="section-card">
                <h5 class="section-title">Relationship Distribution</h5>
                <canvas id="relationshipChart"></canvas>
                <div id="relationshipTable" class="mt-3"></div>
            </div>
        </div>

    </div>

    <!-- PRODUCTS -->

    <div class="section-card">
        <h5 class="section-title">Product Database</h5>

        <p class="text-secondary">
            Produk yang tersimpan dalam Neo4j.
        </p>

        <div id="productsResult" class="loading">
            Loading products...
        </div>
    </div>

    <!-- SENTIMENT -->

    <div class="section-card">
        <h5 class="section-title">Customer Sentiment Analysis</h5>

        <p class="text-secondary">
            Distribusi sentimen berdasarkan ulasan pelanggan.
        </p>

        <div class="row align-items-center">
            <div class="col-lg-6">
                <canvas id="sentimentChart"></canvas>
            </div>

            <div class="col-lg-6">
                <div id="sentimentResult" class="loading">
                    Loading sentiment data...
                </div>
            </div>
        </div>

        <hr>

        <h6 class="fw-bold">Review Samples</h6>
        <div id="reviewResult" class="loading">
            Loading reviews...
        </div>
    </div>

    <!-- RECOMMENDATIONS -->

    <div class="section-card">
        <h5 class="section-title">Product Recommendations</h5>

        <p class="text-secondary">
            Analisis produk yang saling terhubung melalui relasi JUGA_DIBELI.
        </p>

        <div id="recommendationResult" class="loading">
            Loading recommendations...
        </div>
    </div>

    <!-- GRAPH CONNECTIONS -->

    <div class="section-card">
        <h5 class="section-title">Graph Relationship Exploration</h5>

        <p class="text-secondary">
            Hubungan antarproduk, pelanggan, merek, dan ulasan
            dalam database Neo4j.
        </p>

        <div id="graphResult" class="loading">
            Loading graph relationships...
        </div>
    </div>

    <!-- GRAPH ALGORITHM -->

    <div class="section-card">
        <h5 class="section-title">Graph Algorithm: Degree Centrality</h5>

        <p class="text-secondary">
            Degree centrality sederhana dihitung menggunakan Cypher
            berdasarkan jumlah produk unik yang terhubung melalui
            relasi JUGA_DIBELI.
        </p>

        <div class="alert alert-success">
            <strong>Metode:</strong> Cypher-based Degree Centrality.
            Tidak memerlukan Neo4j Graph Data Science (GDS).
        </div>

        <div id="centralityResult" class="loading">
            Calculating product centrality...
        </div>
    </div>

    <!-- INDIVIDUAL MEMBER QUERY ANALYSIS -->

    <div class="section-card" id="memberAnalysis">

        <h4 class="section-title">
            Individual Member Cypher Query Analysis
        </h4>

        <p class="text-secondary">
            Hasil analisis database Neo4j berdasarkan
            pertanyaan dan query Cypher masing-masing anggota kelompok.
        </p>

        <div class="alert alert-success">
            <strong>Data Source:</strong>
            Live query execution from BeepMart Neo4j Database.
        </div>

        <div id="memberQueryResult">
            <div class="loading">Loading member analysis...</div>
        </div>

    </div>


    <footer class="text-center text-secondary py-4">
        BeepMart Graph Analytics Dashboard © 2026
    </footer>

</div>

<script>
const BASE = "<?= base_url('neo4j-dashboard') ?>";

let labelChart = null;
let relationshipChart = null;
let sentimentChart = null;

async function fetchData(endpoint) {
    const response = await fetch(BASE + "/" + endpoint);

    const result = await response.json();

    if (!response.ok || !result.success) {
        throw new Error(result.message || "Failed to retrieve data");
    }

    return result.data;
}

function showError(id, error) {
    document.getElementById(id).innerHTML =
        `<div class="alert alert-danger">
            ${escapeHtml(error.message)}
        </div>`;
}

function escapeHtml(value) {
    return String(value ?? "").replace(/[&<>"']/g, char => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[char]);
}

function createTable(rows, columns) {
    if (!rows || rows.length === 0) {
        return '<p class="text-secondary">No data available.</p>';
    }

    return `
        <div class="table-responsive">
        <table class="table table-sm table-hover align-middle">
            <thead>
                <tr>${columns.map(c => `<th>${escapeHtml(c.label)}</th>`).join("")}</tr>
            </thead>
            <tbody>
                ${rows.map(row => `
                    <tr>
                        ${columns.map(c => `
                            <td>${escapeHtml(c.value(row))}</td>
                        `).join("")}
                    </tr>
                `).join("")}
            </tbody>
        </table>
        </div>
    `;
}

function chart(canvasId, oldChart, labels, values, type = "bar") {
    if (oldChart) oldChart.destroy();

    return new Chart(document.getElementById(canvasId), {
        type,
        data: {
            labels,
            datasets: [{
                label: "Total",
                data: values,
                backgroundColor: [
                    "#286b52",
                    "#77aa89",
                    "#b6d8bf",
                    "#e5b96f",
                    "#8bb6a0",
                    "#9bafc5",
                    "#c6a6b9",
                    "#b7c8a5"
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: type === "doughnut"
                }
            },
            scales: type === "doughnut" ? {} : {
                y: { beginAtZero: true }
            }
        }
    });
}

// DATABASE SUMMARY

async function loadSummary() {
    try {
        const data = await fetchData("summary");

        document.getElementById("totalNodes").textContent =
            Number(data.total_nodes).toLocaleString();

        document.getElementById("totalRelationships").textContent =
            Number(data.total_relationships).toLocaleString();

        document.getElementById("totalLabels").textContent =
            data.total_labels;

        document.getElementById("totalTypes").textContent =
            data.total_relationship_types;

        const labels = data.labels || [];

        labelChart = chart(
            "labelChart",
            labelChart,
            labels.map(x => x.label),
            labels.map(x => Number(x.total))
        );

        document.getElementById("labelTable").innerHTML =
            createTable(labels, [
                {label: "Label", value: x => x.label},
                {label: "Total", value: x => x.total}
            ]);

        const relationships = data.relationships || [];

        relationshipChart = chart(
            "relationshipChart",
            relationshipChart,
            relationships.map(x => x.type),
            relationships.map(x => Number(x.total))
        );

        document.getElementById("relationshipTable").innerHTML =
            createTable(relationships, [
                {label: "Relationship", value: x => x.type},
                {label: "Total", value: x => x.total}
            ]);

    } catch (error) {
        console.error(error);
    }
}

// PRODUCTS

async function loadProducts() {
    try {
        const data = await fetchData("products");

        document.getElementById("productsResult").innerHTML =
            createTable(data, [
                {label: "Product ID", value: x => x.id},
                {label: "ASIN", value: x => x.properties?.asin},
                {label: "Product Name", value: x => x.properties?.title},
                {label: "Price", value: x => x.properties?.price},
                {label: "Rank", value: x => x.properties?.rank}
            ]);

    } catch (error) {
        showError("productsResult", error);
    }
}

// SENTIMENT ANALYSIS

async function loadSentiments() {
    try {
        const data = await fetchData("sentiments");

        const statistics = data.statistics || [];

        sentimentChart = chart(
            "sentimentChart",
            sentimentChart,
            statistics.map(x => x.sentiment?.nama || "Unknown"),
            statistics.map(x => Number(x.total)),
            "doughnut"
        );

        document.getElementById("sentimentResult").innerHTML =
            createTable(statistics, [
                {label: "Sentiment", value: x => x.sentiment?.nama},
                {label: "Total Reviews", value: x => x.total}
            ]);

        document.getElementById("reviewResult").innerHTML =
            createTable((data.reviews || []).slice(0, 15), [
                {label: "Review ID", value: x => x.id},
                {label: "Summary", value: x => x.properties?.summary},
                {label: "Rating", value: x => x.properties?.overall},
                {label: "Verified", value: x => x.properties?.verified}
            ]);

    } catch (error) {
        showError("sentimentResult", error);
    }
}

// RECOMMENDATIONS

async function loadRecommendations() {
    try {
        const data = await fetchData("recommendations");

        document.getElementById("recommendationResult").innerHTML =
            createTable(data, [
                {label: "Original Product", value: x => x.product?.title},
                {label: "Related Product", value: x => x.recommended?.title},
                {label: "Relationship Strength", value: x => x.strength}
            ]);

    } catch (error) {
        showError("recommendationResult", error);
    }
}

// GRAPH EXPLORATION

async function loadGraph() {
    try {
        const data = await fetchData("graph");

        document.getElementById("graphResult").innerHTML =
            createTable(data, [
                {
                    label: "Source",
                    value: x => x.source_labels?.join(", ") +
                        " - " + (x.source_properties?.title ||
                        x.source_properties?.nama ||
                        x.source_properties?.reviewId || x.source)
                },
                {label: "Relationship", value: x => x.relationship},
                {
                    label: "Target",
                    value: x => x.target_labels?.join(", ") +
                        " - " + (x.target_properties?.title ||
                        x.target_properties?.nama ||
                        x.target_properties?.reviewId || x.target)
                }
            ]);

    } catch (error) {
        showError("graphResult", error);
    }
}

// CYPHER-BASED DEGREE CENTRALITY

async function loadCentrality() {
    try {
        const data = await fetchData("centrality");

        document.getElementById("centralityResult").innerHTML =
            createTable(data, [
                {label: "Product", value: x => x.product?.title},
                {label: "Degree Centrality", value: x => x.degree}
            ]);

    } catch (error) {
        showError("centralityResult", error);
    }
}

const memberQueries = [
    {
        member: "Delta Bintang Permana",
        question: "Produk apa saja yang memperoleh rating tinggi dari pelanggan umum namun mendapatkan sentimen negatif dari pelanggan terverifikasi, beserta ringkasan keluhan dari ulasan?",
        endpoint: "query-delta-1",
        queryName: "Rating Tinggi dan Sentimen Negatif"
    },
    {
        member: "Delta Bintang Permana",
        question: "Produk unggulan apa saja dari setiap kategori yang bisa direkomendasikan untuk pembeli baru berdasarkan kombinasi peringkat dan sentimen positif produk?",
        endpoint: "query-delta-2",
        queryName: "Rekomendasi Produk Unggulan"
    },
    {
        member: "Rifat Qurratu Aini Irwandi",
        question: "Produk apa saja yang memiliki hubungan pembelian bersama dengan produk tertentu serta varian dan merek apa yang dimiliki?",
        endpoint: "query-rifat-1",
        queryName: "Frequently Bought Together dan Varian"
    },
    {
        member: "Rifat Qurratu Aini Irwandi",
        question: "Siapa saja pelanggan terverifikasi yang paling aktif menulis ulasan, produk dan merek apa saja yang mereka ulas, serta bagaimana sebaran sentimennya?",
        endpoint: "query-rifat-2",
        queryName: "Top Verified Reviewers"
    },
    {
        member: "Mayandra Suhaira Frisiandi",
        question: "Siapa saja pelanggan yang menunjukkan loyalitas tinggi terhadap suatu merek berdasarkan proporsi transaksi pembelian produk dari merek tersebut?",
        endpoint: "query-mayandra-1",
        queryName: "Brand Loyalty Analysis"
    },
    {
        member: "Mayandra Suhaira Frisiandi",
        question: "Bagaimana perbedaan pola pembelian antara pelanggan terverifikasi dan pelanggan umum berdasarkan kategori produk dan merek yang dibeli?",
        endpoint: "query-mayandra-2",
        queryName: "Customer Purchase Pattern"
    },
    {
        member: "Hidayah Nur Septiani",
        question: "Apakah terdapat pola hubungan antara merek dan kategori produk yang sering dibeli pelanggan, serta merek apa yang paling dominan pada setiap kategori?",
        endpoint: "query-hidayah-1",
        queryName: "Brand Dominance Analysis"
    },
    {
        member: "Hidayah Nur Septiani",
        question: "Bagaimana keterhubungan antarproduk dari merek berbeda melalui relasi JUGA_DIBELI dan bagaimana informasi tersebut digunakan untuk menemukan alternatif produk?",
        endpoint: "query-hidayah-2",
        queryName: "Cross-Brand Product Alternatives"
    }
];

function formatCell(value) {
    if (value === null || value === undefined) {
        return "-";
    }

    if (typeof value === "object") {
        return JSON.stringify(value);
    }

    return String(value);
}

function createDynamicTable(rows) {

    if (!rows || rows.length === 0) {
        return `
            <div class="alert alert-warning mb-0">
                No records found in Neo4j database.
            </div>
        `;
    }

    const columns = [...new Set(
        rows.flatMap(row => Object.keys(row))
    )];

    return `
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-sm align-middle">
                <thead class="table-success">
                    <tr>
                        ${columns.map(column => `
                            <th>${escapeHtml(column)}</th>
                        `).join("")}
                    </tr>
                </thead>

                <tbody>
                    ${rows.map(row => `
                        <tr>
                            ${columns.map(column => `
                                <td style="min-width:120px; max-width:350px;
                                           white-space:normal; word-break:break-word;">
                                    ${escapeHtml(formatCell(row[column]))}
                                </td>
                            `).join("")}
                        </tr>
                    `).join("")}
                </tbody>
            </table>
        </div>
    `;
}

async function loadMemberQuery(item) {

    try {

        const data = await fetchData(item.endpoint);

        const rows = Array.isArray(data)
            ? data
            : data.rows || [];

        return {
            success: true,
            rows: rows
        };

    } catch (error) {

        return {
            success: false,
            error: error.message,
            rows: []
        };
    }
}

async function loadMemberAnalysis() {

    const container = document.getElementById("memberQueryResult");

    container.innerHTML = `
        <div class="loading">
            Executing eight member queries...
        </div>
    `;

    const results = await Promise.all(
        memberQueries.map(item => loadMemberQuery(item))
    );

    const members = [
        ...new Set(memberQueries.map(item => item.member))
    ];

    container.innerHTML = members.map(member => {

        const memberItems = memberQueries
            .map((item, index) => ({...item, ...results[index]}))
            .filter(item => item.member === member);

        return `
            <div class="mb-5">

                <div class="p-3 mb-3 rounded"
                     style="background:#e6f1e9">

                    <h5 class="fw-bold mb-1">
                        ${escapeHtml(member)}
                    </h5>

                    <small class="text-secondary">
                        ${memberItems.length} Cypher Queries
                    </small>

                </div>

                ${memberItems.map((item, index) => `

                    <div class="card border-0 shadow-sm mb-3">

                        <div class="card-body">

                            <div class="d-flex justify-content-between
                                        align-items-center flex-wrap gap-2">

                                <h6 class="fw-bold mb-0">
                                    ${escapeHtml(item.queryName)}
                                </h6>

                                <span class="badge ${
                                    item.success
                                    ? 'bg-success'
                                    : 'bg-danger'
                                }">
                                    ${item.success ? 'Executed' : 'Error'}
                                </span>

                            </div>

                            <p class="text-secondary mt-3 mb-3">
                                ${escapeHtml(item.question)}
                            </p>

                            <details class="mb-3">

                                <summary class="text-success fw-bold"
                                         style="cursor:pointer">
                                    View Cypher Implementation
                                </summary>

                                <div class="mt-2 p-3 rounded"
                                     style="background:#f5f7f5">

                                    <p class="small mb-0">
                                        Executed by:
                                        <strong>
                                            Neo4jDashboard::${[
                                                'queryDelta1',
                                                'queryDelta2',
                                                'queryRifat1',
                                                'queryRifat2',
                                                'queryMayandra1',
                                                'queryMayandra2',
                                                'queryHidayah1',
                                                'queryHidayah2'
                                            ][memberQueries.indexOf(memberQueries.find(
                                                q => q.endpoint === item.endpoint
                                            ))]}
                                        </strong>
                                    </p>

                                    <p class="small text-secondary mt-2 mb-0">
                                        The complete Cypher statement is
                                        implemented in the corresponding
                                        controller method.
                                    </p>

                                </div>

                            </details>

                            <hr>

                            <div class="d-flex justify-content-between
                                        align-items-center mb-3">

                                <strong>Query Results</strong>

                                <span class="badge badge-green">
                                    ${item.success
                                        ? item.rows.length + ' Records'
                                        : 'Unavailable'}
                                </span>

                            </div>

                            ${
                                item.success
                                ? createDynamicTable(item.rows)
                                : `<div class="alert alert-danger">
                                      ${escapeHtml(item.error)}
                                   </div>`
                            }

                        </div>

                    </div>

                `).join("")}

            </div>
        `;

    }).join("");
}


async function loadAll() {

    await Promise.all([
        loadSummary(),
        loadProducts(),
        loadSentiments(),
        loadRecommendations(),
        loadGraph(),
        loadCentrality(),
        loadMemberAnalysis()
    ]);

}

loadAll();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
