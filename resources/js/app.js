import "./bootstrap";
import ApexCharts from "apexcharts";

function updateChartColors(theme) {
    const textColor = theme === "dark" ? "#f9fafb" : "#1f2937";
    const tooltipTextColor = theme === "dark" ? "#1f2937" : "#f9fafb";

    ApexCharts.exec("area-chart", "updateOptions", {
        xaxis: { labels: { style: { colors: textColor } } },
        yaxis: { labels: { style: { colors: textColor } } },
        legend: { labels: { colors: textColor } },
        tooltip: {
            theme: theme,
            style: {
                foreColor: tooltipTextColor,
            },
        },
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
