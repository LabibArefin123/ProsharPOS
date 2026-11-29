document.addEventListener("DOMContentLoaded", function () {
    const canvas = document.getElementById("businessSalesChart");

    if (!canvas || typeof Chart === "undefined") {
        return;
    }

    const chartData = JSON.parse(canvas.dataset.sales);

    const currentTotal = document.getElementById("currentSalesTotal");
    const previousTotal = document.getElementById("previousSalesTotal");
    const percentage = document.getElementById("salesPercentage");

    const buttons = document.querySelectorAll("[data-period]");

    const formatMoney = (value) => {
        return (
            "৳ " +
            Number(value).toLocaleString("en-BD", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            })
        );
    };

    const chart = new Chart(canvas, {
        type: "line",

        data: {
            labels: [],

            datasets: [
                {
                    label: "Current Period",
                    data: [],
                    borderColor: "#3973df",
                    backgroundColor: "rgba(57, 115, 223, 0.10)",
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointRadius: 3,
                    pointHoverRadius: 6,
                },
                {
                    label: "Previous Period",
                    data: [],
                    borderColor: "#a0a9b8",
                    backgroundColor: "transparent",
                    borderDash: [6, 5],
                    tension: 0.4,
                    borderWidth: 2,
                    pointRadius: 2,
                },
            ],
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                intersect: false,
                mode: "index",
            },

            plugins: {
                legend: {
                    position: "bottom",
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                    },
                },

                tooltip: {
                    callbacks: {
                        label: (context) => {
                            return (
                                context.dataset.label +
                                ": " +
                                formatMoney(context.parsed.y)
                            );
                        },
                    },
                },
            },

            scales: {
                y: {
                    beginAtZero: true,

                    ticks: {
                        callback: (value) => {
                            return "৳ " + Number(value).toLocaleString("en-BD");
                        },
                    },

                    grid: {
                        color: "rgba(0,0,0,0.05)",
                    },
                },

                x: {
                    grid: {
                        display: false,
                    },
                },
            },
        },
    });

    function updateChart(period) {
        const data = chartData[period];

        if (!data) return;

        chart.data.labels = data.labels;

        chart.data.datasets[0].data = data.current;
        chart.data.datasets[1].data = data.previous;

        chart.update();

        currentTotal.textContent = formatMoney(data.current_total);

        previousTotal.textContent = formatMoney(data.previous_total);

        const change = Number(data.percentage);

        percentage.textContent =
            (change > 0 ? "+" : "") + change.toFixed(2) + "%";

        percentage.classList.toggle("text-success", change >= 0);
        percentage.classList.toggle("text-danger", change < 0);
    }

    buttons.forEach((button) => {
        button.addEventListener("click", function () {
            buttons.forEach((item) => item.classList.remove("active"));

            this.classList.add("active");

            updateChart(this.dataset.period);
        });
    });

    updateChart("7days");
});
