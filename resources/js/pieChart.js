import ApexCharts from "apexcharts";
import { getExpenseBreakdown } from "./api";

export function renderPieChart(expenses, selector) {
    const options = {
        series: expenses.series,
        chart: {
            type: "pie",
            id: "pie-chart",
        },
        labels: expenses.categories,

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
