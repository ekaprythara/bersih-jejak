import Heading from "@/components/heading";
import { Head, router, useForm, usePage } from "@inertiajs/react";
import { dashboard } from "@/routes";
import { formatRupiah } from "@/lib/utils";
import { ArrowDownRight, TrendingUp, Wallet, X } from "lucide-react";
import {
    PieChart,
    Pie,
    Cell,
    ResponsiveContainer,
    BarChart,
    Bar,
    XAxis,
    YAxis,
    Tooltip,
    LineChart,
    Line,
    Legend,
} from "recharts";
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/components/ui/select";
import { Button } from "@/components/ui/button";
import { BranchType } from "@/types/data-types";

export default function Dashboard({
    card,
    charts,
    branches,
    filters,
}: {
    card: {
        total_revenue: number;
        total_expense: number;
        net_profit: number;
        total_cash: number;
        total_transfer: number;
    };
    charts: {
        status_pengerjaan: { name: string; value: number; color: string }[];
        layanan_terlaris: { name: string; total: number }[];
        pendapatan_bulanan: any[]; // Dibuat fleksibel (dynamic keys)
    };
    branches: BranchType[];
    filters: {
        branch_id: number | string;
    };
}) {
    const { auth } = usePage().props;
    const currentUser = auth.user;

    const form = useForm({
        branch_id: filters?.branch_id || "all",
    });

    const handleFilterChange = (updatedFields: Record<string, any>) => {
        const newData = {
            ...form.data,
            ...updatedFields,
        };
        form.setData(newData as any);
        router.get(dashboard(), newData, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
    };

    const handleReset = () => {
        form.setData({
            branch_id: "all",
        });
        router.get(
            dashboard(),
            {},
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            },
        );
    };

    const isFiltered = form.data.branch_id !== "all" && currentUser.is_owner;

    // Daftar warna otomatis untuk garis grafik cabang yang dinamis
    const branchColors = [
        "#2563eb",
        "#f97316",
        "#10b981",
        "#8b5cf6",
        "#ec4899",
        "#06b6d4",
    ];

    // Cek apakah masing-masing statistik benar-benar punya nilai/data
    const hasStatusPengerjaan =
        Array.isArray(charts.status_pengerjaan) &&
        charts.status_pengerjaan.length > 0 &&
        charts.status_pengerjaan.some((item) => Number(item.value) > 0);

    const hasLayananTerlaris =
        Array.isArray(charts.layanan_terlaris) &&
        charts.layanan_terlaris.length > 0 &&
        charts.layanan_terlaris.some((item) => Number(item.total) > 0);

    const branchKeys =
        Array.isArray(charts.pendapatan_bulanan) &&
        charts.pendapatan_bulanan.length > 0
            ? Object.keys(charts.pendapatan_bulanan[0]).filter(
                  (key) => key !== "month",
              )
            : [];

    const hasPendapatanBulanan =
        Array.isArray(charts.pendapatan_bulanan) &&
        charts.pendapatan_bulanan.length > 0 &&
        branchKeys.length > 0 &&
        charts.pendapatan_bulanan.some((row) =>
            branchKeys.some((key) => Number(row[key] ?? 0) > 0),
        );

    return (
        <>
            <Head title="Dashboard" />

            <div className="flex h-full flex-1 flex-col gap-8 overflow-x-auto rounded-xl p-4 dark:bg-[#11161d] dark:text-neutral-100">
                <div className="flex flex-col md:flex-row items-start gap-4 md:items-center md:justify-between">
                    {/*Mengubah Bagian Header*/}
                    <Heading
                        title="Dashboard"
                        description={`Ringkasan pendapatan, pengeluaran, dan laba bersih bulan ini dari ${currentUser.is_owner ? "cabang yang dipilih." : `cabang ${currentUser.branch.name}`}`}
                    />

                    <div className="flex items-center gap-2">
                        {currentUser.is_owner && (
                            <Select
                                value={String(form.data.branch_id)}
                                onValueChange={(value) =>
                                    handleFilterChange({ branch_id: value })
                                }
                            >
                                <SelectTrigger
                                    id="branch_id"
                                    className="w-52 dark:bg-[#18202a] dark:border-[#283444] dark:text-neutral-100"
                                >
                                    <SelectValue
                                        placeholder="Pilih Cabang"
                                        className="text-muted-foreground"
                                    />
                                </SelectTrigger>
                                <SelectContent className="dark:bg-[#18202a] dark:border-[#283444] dark:text-neutral-100">
                                    <SelectGroup>
                                        <SelectItem value="all">
                                            Semua Cabang
                                        </SelectItem>
                                        {branches.map((branch) => (
                                            <SelectItem
                                                key={branch.id}
                                                value={String(branch.id)}
                                            >
                                                {branch.name}
                                            </SelectItem>
                                        ))}
                                    </SelectGroup>
                                </SelectContent>
                            </Select>
                        )}

                        {isFiltered && (
                            <button type="button" onClick={handleReset}>
                                <span className="text-xs text-red-500 hover:text-red-600 font-semibold hover:cursor-pointer text-left sm:text-right">
                                    Reset Filter
                                </span>
                            </button>
                        )}
                    </div>
                </div>

                {/* Grid 3 Card Atas: Pendapatan, Pengeluaran, Laba Bersih */}
                <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    {/* 1. Total Pendapatan */}
                    <div className="relative overflow-hidden bg-white dark:bg-[#18202a] border border-neutral-200/80 dark:border-[#283444] rounded-xl p-5 shadow-xs hover:shadow-md transition-all duration-300 group">
                        <div className="flex items-start justify-between">
                            <div className="flex flex-col space-y-1">
                                <span className="font-semibold text-neutral-400 dark:text-neutral-400 uppercase text-xs tracking-wider">
                                    Total Pendapatan
                                </span>
                                <span className="text-sm text-neutral-700 dark:text-neutral-300 font-semibold">
                                    Bulan Ini
                                </span>
                            </div>
                            <div className="p-2.5 ml-4 bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 rounded-lg group-hover:scale-110 transition-transform duration-300">
                                <TrendingUp className="w-5 h-5" />
                            </div>
                        </div>
                        <div className="mt-4 pt-3">
                            <span className="text-xl font-bold text-neutral-950 dark:text-white tracking-tight tabular-nums">
                                {formatRupiah(card.total_revenue)}
                            </span>
                        </div>
                    </div>

                    {/* 2. Total Pengeluaran */}
                    <div className="relative overflow-hidden bg-white dark:bg-[#18202a] border border-neutral-200/80 dark:border-[#283444] rounded-xl p-5 shadow-xs hover:shadow-md transition-all duration-300 group">
                        <div className="flex items-start justify-between">
                            <div className="flex flex-col space-y-1">
                                <span className="font-semibold text-neutral-400 dark:text-neutral-400 uppercase text-xs tracking-wider">
                                    Total Pengeluaran
                                </span>
                                <span className="text-sm text-neutral-700 dark:text-neutral-300 font-semibold">
                                    Bulan Ini
                                </span>
                            </div>
                            <div className="p-2.5 ml-4 bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 rounded-lg group-hover:scale-110 transition-transform duration-300">
                                <ArrowDownRight className="w-5 h-5" />
                            </div>
                        </div>
                        <div className="mt-4 pt-3">
                            <span className="text-xl font-bold text-neutral-950 dark:text-white tracking-tight tabular-nums">
                                {formatRupiah(card.total_expense)}
                            </span>
                        </div>
                    </div>

                    {/* 3. Laba Bersih */}
                    <div className="relative overflow-hidden bg-white dark:bg-[#18202a] border border-neutral-200/80 dark:border-[#283444] rounded-xl p-5 shadow-xs hover:shadow-md transition-all duration-300 group">
                        <div className="flex items-start justify-between">
                            <div className="flex flex-col space-y-1">
                                <span className="font-semibold text-neutral-400 dark:text-neutral-400 uppercase text-xs tracking-wider">
                                    Laba Bersih
                                </span>
                                <span className="text-sm text-neutral-700 dark:text-neutral-300 font-semibold">
                                    Pendapatan - Pengeluaran
                                </span>
                            </div>
                            <div
                                className={`p-2.5 ml-4 rounded-lg group-hover:scale-110 transition-transform duration-300 ${
                                    card.net_profit >= 0
                                        ? "bg-sky-50 dark:bg-sky-950/60 text-sky-600 dark:text-sky-400"
                                        : "bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400"
                                }`}
                            >
                                <Wallet className="w-5 h-5" />
                            </div>
                        </div>
                        <div className="mt-4 pt-3">
                            <span
                                className={`text-xl font-bold tracking-tight tabular-nums ${
                                    card.net_profit >= 0
                                        ? "text-neutral-950 dark:text-white"
                                        : "text-rose-600 dark:text-rose-400"
                                }`}
                            >
                                {formatRupiah(card.net_profit)}
                            </span>
                        </div>
                    </div>
                </div>

                <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {/* 1. Status Pengerjaan (Donut Chart) */}
                    <div className="bg-white dark:bg-[#18202a] border border-neutral-200/80 dark:border-[#283444] rounded-xl p-6 shadow-xs flex flex-col justify-between">
                        <h3 className="text-base font-bold text-neutral-900 dark:text-white mb-4">
                            Status Pengerjaan
                        </h3>

                        {hasStatusPengerjaan ? (
                            <>
                                <div className="h-64 w-full flex items-center justify-center">
                                    <ResponsiveContainer
                                        width="100%"
                                        height="100%"
                                    >
                                        <PieChart>
                                            <Pie
                                                data={charts.status_pengerjaan}
                                                innerRadius={60}
                                                outerRadius={80}
                                                paddingAngle={4}
                                                dataKey="value"
                                            >
                                                {charts.status_pengerjaan.map(
                                                    (entry, index) => (
                                                        <Cell
                                                            key={`cell-${index}`}
                                                            fill={entry.color}
                                                        />
                                                    ),
                                                )}
                                            </Pie>
                                            <Tooltip
                                                contentStyle={{
                                                    backgroundColor: "#18202a",
                                                    borderColor: "#283444",
                                                    color: "#f8fafc",
                                                }}
                                                itemStyle={{ color: "#f8fafc" }}
                                            />
                                        </PieChart>
                                    </ResponsiveContainer>
                                </div>

                                {/* Keterangan Custom Legend */}
                                <div className="flex flex-col gap-2 mt-2">
                                    {charts.status_pengerjaan.map(
                                        (item, index) => (
                                            <div
                                                key={index}
                                                className="flex items-center justify-between text-sm"
                                            >
                                                <div className="flex items-center gap-2">
                                                    <span
                                                        className="w-3 h-3 rounded-full"
                                                        style={{
                                                            backgroundColor:
                                                                item.color,
                                                        }}
                                                    ></span>
                                                    <span className="text-neutral-600 dark:text-neutral-300 font-medium">
                                                        {item.name}
                                                    </span>
                                                </div>
                                                <span className="font-bold text-neutral-900 dark:text-white">
                                                    {item.value}
                                                </span>
                                            </div>
                                        ),
                                    )}
                                </div>
                            </>
                        ) : (
                            <div className="h-72 w-full flex items-center justify-center text-center px-4">
                                <p className="text-sm text-neutral-500 dark:text-neutral-400">
                                    Belum ada data status pengerjaan.
                                </p>
                            </div>
                        )}
                    </div>

                    {/* 2. Layanan Terlaris (Bar Chart) */}
                    <div className="bg-white dark:bg-[#18202a] border border-neutral-200/80 dark:border-[#283444] rounded-xl p-6 shadow-xs flex flex-col justify-between">
                        <h3 className="text-base font-bold text-neutral-900 dark:text-white mb-4">
                            Layanan Terlaris
                        </h3>

                        {hasLayananTerlaris ? (
                            <div className="h-72 w-full">
                                <ResponsiveContainer width="100%" height="100%">
                                    <BarChart
                                        data={charts.layanan_terlaris}
                                        margin={{
                                            top: 20,
                                            right: 10,
                                            left: -20,
                                            bottom: 0,
                                        }}
                                    >
                                        <XAxis
                                            dataKey="name"
                                            tick={{
                                                fontSize: 12,
                                                fill: "#94a3b8",
                                            }}
                                            stroke="#475569"
                                        />
                                        <YAxis
                                            tick={{
                                                fontSize: 12,
                                                fill: "#94a3b8",
                                            }}
                                            stroke="#475569"
                                        />
                                        <Tooltip
                                            cursor={{ fill: "transparent" }}
                                            contentStyle={{
                                                backgroundColor: "#18202a",
                                                borderColor: "#283444",
                                                color: "#f8fafc",
                                            }}
                                            itemStyle={{ color: "#f8fafc" }}
                                        />
                                        <Bar
                                            dataKey="total"
                                            fill="#2563eb"
                                            radius={[6, 6, 0, 0]}
                                        />
                                    </BarChart>
                                </ResponsiveContainer>
                            </div>
                        ) : (
                            <div className="h-72 w-full flex items-center justify-center text-center px-4">
                                <p className="text-sm text-neutral-500 dark:text-neutral-400">
                                    Belum ada data layanan terlaris.
                                </p>
                            </div>
                        )}
                    </div>

                    {/* 3. Pendapatan Bulanan (Line Chart Dinamis) */}
                    <div className="bg-white dark:bg-[#18202a] border border-neutral-200/80 dark:border-[#283444] rounded-xl p-6 shadow-xs flex flex-col justify-between">
                        <h3 className="text-base font-bold text-neutral-900 dark:text-white mb-4">
                            Pendapatan Bulanan
                        </h3>

                        {hasPendapatanBulanan ? (
                            <div className="h-72 w-full">
                                <ResponsiveContainer width="100%" height="100%">
                                    <LineChart
                                        data={charts.pendapatan_bulanan}
                                        margin={{
                                            top: 20,
                                            right: 10,
                                            left: -10,
                                            bottom: 0,
                                        }}
                                    >
                                        <XAxis
                                            dataKey="month"
                                            tick={{
                                                fontSize: 12,
                                                fill: "#94a3b8",
                                            }}
                                            stroke="#475569"
                                        />
                                        <YAxis
                                            tick={{
                                                fontSize: 12,
                                                fill: "#94a3b8",
                                            }}
                                            stroke="#475569"
                                        />
                                        <Tooltip
                                            formatter={(value) =>
                                                formatRupiah(Number(value))
                                            }
                                            contentStyle={{
                                                backgroundColor: "#18202a",
                                                borderColor: "#283444",
                                                color: "#f8fafc",
                                            }}
                                            itemStyle={{ color: "#f8fafc" }}
                                        />
                                        <Legend
                                            verticalAlign="bottom"
                                            height={36}
                                            wrapperStyle={{ color: "#cbd5e1" }}
                                        />

                                        {/* Render garis cabang secara dinamis berdasarkan data */}
                                        {branchKeys.map((branchName, idx) => (
                                            <Line
                                                key={branchName}
                                                type="monotone"
                                                dataKey={branchName}
                                                stroke={
                                                    branchColors[
                                                        idx %
                                                            branchColors.length
                                                    ]
                                                }
                                                strokeWidth={2}
                                                dot={false}
                                            />
                                        ))}
                                    </LineChart>
                                </ResponsiveContainer>
                            </div>
                        ) : (
                            <div className="h-72 w-full flex items-center justify-center text-center px-4">
                                <p className="text-sm text-neutral-500 dark:text-neutral-400">
                                    Belum ada data pendapatan bulanan.
                                </p>
                            </div>
                        )}
                    </div>
                </div>

                {/* Ringkasan Keuangan Keseluruhan */}
                <div className="bg-white dark:bg-[#18202a] border border-neutral-200/80 dark:border-[#283444] rounded-xl p-6 shadow-xs">
                    <h3 className="text-base font-bold text-neutral-900 dark:text-white mb-6">
                        Ringkasan Keuangan Keseluruhan
                    </h3>

                    <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-6">
                        <div className="flex flex-col space-y-1">
                            <span className="text-xs sm:text-sm font-medium text-neutral-400 dark:text-neutral-400">
                                Total Cash
                            </span>
                            <span className="text-base sm:text-lg font-bold text-neutral-900 dark:text-white tabular-nums">
                                {formatRupiah(card.total_cash)}
                            </span>
                        </div>

                        <div className="flex flex-col space-y-1">
                            <span className="text-xs sm:text-sm font-medium text-neutral-400 dark:text-neutral-400">
                                Total Transfer
                            </span>
                            <span className="text-base sm:text-lg font-bold text-neutral-900 dark:text-white tabular-nums">
                                {formatRupiah(card.total_transfer)}
                            </span>
                        </div>

                        <div className="flex flex-col space-y-1">
                            <span className="text-xs sm:text-sm font-medium text-neutral-400 dark:text-neutral-400">
                                Total Pendapatan
                            </span>
                            <span className="text-base sm:text-lg font-bold text-neutral-900 dark:text-white tabular-nums">
                                {formatRupiah(card.total_revenue)}
                            </span>
                        </div>

                        <div className="flex flex-col space-y-1">
                            <span className="text-xs sm:text-sm font-medium text-neutral-400 dark:text-neutral-400">
                                Total Pengeluaran
                            </span>
                            <span className="text-base sm:text-lg font-bold text-rose-600 dark:text-rose-400 tabular-nums">
                                {formatRupiah(card.total_expense)}
                            </span>
                        </div>

                        <div className="flex flex-col space-y-1 col-span-2 sm:col-span-1">
                            <span className="text-xs sm:text-sm font-medium text-neutral-400 dark:text-neutral-400">
                                Total Laba Bersih
                            </span>
                            <span
                                className={`text-base sm:text-lg font-bold tabular-nums ${
                                    card.net_profit >= 0
                                        ? "text-emerald-600 dark:text-emerald-400"
                                        : "text-rose-600 dark:text-rose-400"
                                }`}
                            >
                                {formatRupiah(card.net_profit)}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}

Dashboard.layout = {
    breadcrumbs: [
        {
            title: "Dashboard",
            href: dashboard(),
        },
    ],
};
