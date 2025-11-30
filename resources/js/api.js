import axios from "axios";

const api = axios.create({
    baseURL: "/api",
});

export async function getTransactions() {
    const response = await api.get("/transactions");

    if (response.status !== 200) {
        throw new Error("Failed to fetch transactions");
    }

    console.log(response.data);

    return response.data;
}
