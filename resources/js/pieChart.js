import ApexCharts from "apexcharts";

export function renderPieChart(selector = "#pie-chart") {
    const options = {
        series: [44, 55, 13, 43, 22],
        chart: {
            type: "pie",
            id: "pie-chart",
        },
        labels: ["Bills", "Groceries", "Leisure", "Furniture", "Appliances"],

        legend: {
            position: "bottom",
            horizontalAlign: "center",
            fontSize: "14px",
            itemMargin: {
                horizontal: 10,
                vertical: 5,
            },
        },

        responsive: [
            {
                breakpoint: 480,
                options: {
                    chart: {
                        width: "100%",
                        height: "100%",
                    },
                },
            },
        ],
    };

    const chart = new ApexCharts(document.querySelector(selector), options);
    chart.render();
    return chart;
}
