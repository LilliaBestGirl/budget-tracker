import axios from "axios";

export const api = axios.create({
    baseURL: "/api",
});

export async function getTransactionHistory() {
    const response = await api.get("/transactions");

    if (response.status !== 200) {
        throw new Error("Failed to fetch transactions");
    }

    return response.data;
}

export async function getExpenseBreakdown() {
    const response = await api.get("/expense-breakdown");

    if (response.status !== 200) {
        throw new Error("Failed to fetch expense breakdown");
    }

    return response.data;
}
