import { getTransactionHistory, getExpenseBreakdown } from "./api";
import { renderAreaChart } from "./areaChart";
import { renderPieChart } from "./pieChart";

export async function loadAreaChart() {
    let transactions;

    try {
        transactions = await getTransactionHistory();
    } catch (error) {
        console.error("Error loading chart data:", error);
        return;
    }

    renderAreaChart(transactions, "#current-area-chart");
}

export async function loadPieChart() {
    let expenses;

    try {
        expenses = await getExpenseBreakdown();
    } catch (error) {
        console.error("Error loading chart data:", error);
        return;
    }

    renderPieChart(expenses, "#current-pie-chart");
}
