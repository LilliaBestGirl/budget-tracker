import "./bootstrap";
import { renderPieChart } from "./pieChart";
import { renderAreaChart } from "./areaChart";
import ApexCharts from "apexcharts";

function updateChartColors(theme) {
    const textColor = theme === "dark" ? "#f9fafb" : "#1f2937";

    ApexCharts.exec("area-chart", "updateOptions", {
        xaxis: { labels: { style: { colors: textColor } } },
        yaxis: { labels: { style: { colors: textColor } } },
        legend: { labels: { colors: textColor } },
    });

    ApexCharts.exec("pie-chart", "updateOptions", {
        legend: { labels: { colors: textColor } },
    });
}

window.addEventListener("theme:updated", (event) => {
    updateChartColors(event.detail.theme);
});

document.addEventListener("DOMContentLoaded", () => {
    const initialTheme =
        localStorage.theme ||
        (window.matchMedia("(prefers-color-scheme: dark)").matches
            ? "dark"
            : "light");

    updateChartColors(initialTheme);
});

renderAreaChart();
renderPieChart();
