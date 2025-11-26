import "./bootstrap";
import { renderLineChart } from "./lineChart";
import { renderPieChart } from "./pieChart";
import ApexCharts from "apexcharts";

const date = new Date();
const year = date.getFullYear();
const month = date.getMonth();

const daysInMonth = new Date(year, month, 0).getDate();
const categories = Array.from({ length: daysInMonth }, (_, i) => i + 1);
console.log(categories);

document.addEventListener("alpine:init", () => {
    Alpine.store("theme", {
        darkMode: JSON.parse(localStorage.getItem("darkMode")) ?? false,
    });

    Alpine.effect(() => {
        const isDark = Alpine.store("theme").darkMode;
        const textColor = isDark ? "#f9fafb" : "#1f2937";

        ApexCharts.exec("line-chart", "updateOptions", {
            xaxis: {
                categories: categories,
                labels: { style: { colors: textColor } },
            },
            yaxis: { labels: { style: { colors: textColor } } },
            legend: { labels: { colors: textColor } },
        });

        ApexCharts.exec("pie-chart", "updateOptions", {
            legend: {
                labels: {
                    colors: textColor,
                },
            },
        });
    });
});

renderLineChart(categories);
renderPieChart();
