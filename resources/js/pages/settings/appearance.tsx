import { Head } from "@inertiajs/react";
import AppearanceTabs from "@/components/appearance-tabs";
import Heading from "@/components/heading";
import { edit as editAppearance } from "@/routes/appearance";

export default function Appearance() {
    return (
        <>
            <Head title="Pengaturan Penampilan" />

            <h1 className="sr-only">Pengaturan Penampilan</h1>

            <div className="space-y-6">
                <Heading
                    variant="small"
                    title="Pengaturan Penampilan"
                    description="Perbarui penampilan aplikasi."
                />
                <AppearanceTabs />
            </div>
        </>
    );
}

Appearance.layout = {
    breadcrumbs: [
        {
            title: "Pengaturan Penampilan",
            href: editAppearance(),
        },
    ],
};
