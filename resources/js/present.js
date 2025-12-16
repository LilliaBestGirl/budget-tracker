import { api } from "./api";
import { renderAreaChart } from "./areaChart";
import { renderPieChart } from "./pieChart";

window.getPresentData = function () {
    return {
        isLoading: false,

        history: null,
        expenseBreakdown: null,

        init() {
            this.fetchAndRenderCharts();
        },

        async fetchAndRenderCharts() {
            try {
                this.isLoading = true;

                const historyResponse = await api.get("/transactions");
                const expenseBreakdownResponse =
                    await api.get("/expense-breakdown");

                this.history = historyResponse.data;
                this.expenseBreakdown = expenseBreakdownResponse.data;

                this.$nextTick(() => {
                    renderAreaChart(this.history, "#present-area-chart");
                    renderPieChart(this.expenseBreakdown, "#present-pie-chart");
                });
            } catch (error) {
                console.error("Error fetching present data:", error);
            } finally {
                this.isLoading = false;
            }
        },
    };
};
