import "./bootstrap";

import Alpine from "alpinejs";

import Chart from "chart.js/auto";

window.Alpine = Alpine;

Alpine.start();

// Lately Café Dashboard Sales Chart (botanical green, interactive)
function initializeDashboardChart() {
    const canvas = document.getElementById("salesChart");

    // Stop if the current page does not contain the chart.
    if (!canvas) {
        return;
    }

    // Data from the Blade page. counts and dates are optional.
    const labels = JSON.parse(canvas.dataset.labels || "[]");
    const values = JSON.parse(canvas.dataset.values || "[]");
    const counts = JSON.parse(canvas.dataset.counts || "[]");
    const dates = JSON.parse(canvas.dataset.dates || "[]");

    const peso = (amount) =>
        "₱" +
        Number(amount).toLocaleString("en-PH", {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        });

    new Chart(canvas, {
        type: "line",

        data: {
            labels: labels,

            datasets: [
                {
                    label: "Sales Revenue",
                    data: values,

                    borderColor: "#4A6636",
                    borderWidth: 3,
                    tension: 0.4,

                    // Soft translucent green gradient under the line
                    fill: true,
                    backgroundColor: (context) => {
                        const { chart } = context;
                        const area = chart.chartArea;

                        if (!area) {
                            return "rgba(95, 123, 71, 0.2)";
                        }

                        const gradient = chart.ctx.createLinearGradient(
                            0,
                            area.top,
                            0,
                            area.bottom,
                        );
                        gradient.addColorStop(0, "rgba(95, 123, 71, 0.38)");
                        gradient.addColorStop(1, "rgba(95, 123, 71, 0.02)");

                        return gradient;
                    },

                    // Visible nodes on every data point
                    pointRadius: 4,
                    pointHoverRadius: 7,
                    pointHitRadius: 24,
                    pointBackgroundColor: "#F4F7F0",
                    pointBorderColor: "#4A6636",
                    pointBorderWidth: 2,
                },
            ],
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            // Works for mouse hover and touch/tap
            interaction: {
                mode: "index",
                intersect: false,
            },

            plugins: {
                legend: {
                    display: false,
                },

                // Dark-glass floating tooltip
                tooltip: {
                    backgroundColor: "rgba(27, 22, 19, 0.88)",
                    borderColor: "rgba(255, 255, 255, 0.2)",
                    borderWidth: 1,
                    padding: 12,
                    cornerRadius: 12,
                    displayColors: false,
                    titleFont: { weight: "600" },

                    callbacks: {
                        title: function (items) {
                            const index = items[0].dataIndex;
                            return dates[index] || labels[index];
                        },

                        label: function (context) {
                            const lines = [
                                "Revenue: " + peso(context.parsed.y),
                            ];

                            const count = counts[context.dataIndex];

                            if (count !== undefined) {
                                lines.push(
                                    count +
                                        (Number(count) === 1
                                            ? " Transaction"
                                            : " Transactions"),
                                );
                            }

                            return lines;
                        },
                    },
                },
            },

            scales: {
                x: {
                    grid: {
                        display: false,
                    },
                    border: {
                        display: false,
                    },
                    ticks: {
                        color: "#5A6352",
                    },
                },

                y: {
                    beginAtZero: true,
                    grid: { color: "rgba(27, 22, 19, 0.12)" },
                    border: {
                        display: false,
                    },
                    ticks: {
                        color: "#5A6352",
                        callback: function (value) {
                            return "₱" + Number(value).toLocaleString("en-PH");
                        },
                    },
                },
            },
        },
    });
}

// Initialize after the HTML document is ready.
if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initializeDashboardChart);
} else {
    initializeDashboardChart();
}
