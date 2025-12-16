import { api } from "./api";
import { renderAreaChart } from "./areaChart";
import { renderPieChart } from "./pieChart";

window.getArchiveData = function (params) {
    return {
        isLoading: false,

        data: {
            transactionCount: 0,
            history: [],
            expenseBreakdown: [],
        },

        year: null,
        month: null,

        newYear: null,
        newMonth: null,

        init() {
            this.year = params.initialYear;
            this.month = params.initialMonth;

            this.newYear = params.initialYear;
            this.newMonth = params.initialMonth;

            this.fetchAndRenderCharts();
        },

        async fetchAndRenderCharts() {
            try {
                const dataResponse = await api.get(
                    `/archive/data/${this.year}/${this.month}`,
                );

                this.$nextTick(() => {
                    this.data.transactionCount =
                        dataResponse.data.transactionCount;
                    this.data.history = dataResponse.data.history;
                    this.data.expenseBreakdown =
                        dataResponse.data.expenseBreakdown;

                    renderAreaChart(this.data.history, "#archive-area-chart");
                    renderPieChart(
                        this.data.expenseBreakdown,
                        "#archive-pie-chart",
                    );
                });
            } catch (error) {
                console.error("Error fetching archive data:", error);
                return;
            } finally {
                this.isLoading = false;
            }
        },

        handleFormSubmit() {
            window.location.href = `/archive/${this.newYear}/${this.newMonth}`;
        },
    };
};
