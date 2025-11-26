import ApexCharts from "apexcharts";

export function renderLineChart(categories, selector = "#line-chart") {
    const options = {
        chart: {
            type: "line",
            id: "line-chart",
            height: "200%",
            width: "100%",
        },
        series: [
            {
                name: "sales",
                data: [30, 40, 35, 50, 49, 60, 70, 91, 125, 133, 95],
            },
        ],
        xaxis: {
            categories: categories,
        },
    };

    const chart = new ApexCharts(document.querySelector(selector), options);
    chart.render();
    return chart;
}
