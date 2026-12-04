import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from "@/components/ui/dialog";
import { Field, FieldGroup } from "@/components/ui/field";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Button } from "@/components/ui/button";
import { useForm } from "@inertiajs/react";
import { toast } from "sonner";
import { SubmitEventHandler, useState } from "react";
import InputError from "@/components/input-error";
import { store } from "@/routes/services";

export const CreateServiceDialog = () => {
    const [isOpen, setIsOpen] = useState(false);

    const form = useForm({
        name: "",
        price: "",
        estimated_days: "",
    });

    const handleSubmit: SubmitEventHandler<HTMLFormElement> = (e) => {
        e.preventDefault();

        form.post(store.url(), {
            onSuccess: () => {
                toast.success("Service berhasil ditambahkan.");
                form.reset();
                setIsOpen(false);
            },
            onError: (errors) => {
                console.log("Validation Errors:", errors);
                toast.error("Gagal menyimpan data service.");
            },
        });
    };

    return (
        <Dialog open={isOpen} onOpenChange={setIsOpen}>
            <DialogTrigger asChild>
                <Button>
                    <span className="font-semibold">Tambah Layanan</span>
                </Button>
            </DialogTrigger>

            <DialogContent>
                <form onSubmit={handleSubmit} className="flex flex-col gap-4">
                    <DialogHeader>
                        <DialogTitle>Tambah Layanan</DialogTitle>
                        <DialogDescription>
                            Menambahkan Layanan baru ke dalam sistem.
                        </DialogDescription>
                    </DialogHeader>

                    <FieldGroup>
                        <Field data-invalid={!!form.errors.name}>
                            <Label htmlFor="name">Nama</Label>
                            <Input
                                id="name"
                                name="name"
                                placeholder="Budi Santoso"
                                value={form.data.name}
                                onChange={(e) =>
                                    form.setData("name", e.target.value)
                                }
                                aria-invalid={!!form.errors.name}
                            />
                            <InputError message={form.errors.name} />
                        </Field>

                        <Field data-invalid={!!form.errors.price}>
                            <Label htmlFor="price">Harga (Rp.)</Label>
                            <Input
                                id="price"
                                name="price"
                                placeholder="25000"
                                type="number"
                                min={0}
                                step={1000}
                                value={form.data.price}
                                onChange={(e) =>
                                    form.setData("price", e.target.value)
                                }
                                aria-invalid={!!form.errors.price}
                            />
                            <InputError message={form.errors.price} />
                        </Field>

                        <Field data-invalid={!!form.errors.estimated_days}>
                            <Label htmlFor="estimated_days">
                                Estimasi (Hari)
                            </Label>
                            <Input
                                id="estimated_days"
                                name="estimated_days"
                                placeholder="5"
                                type="number"
                                min={0}
                                step={1}
                                value={form.data.estimated_days}
                                onChange={(e) =>
                                    form.setData(
                                        "estimated_days",
                                        e.target.value,
                                    )
                                }
                                aria-invalid={!!form.errors.estimated_days}
                            />
                            <InputError message={form.errors.estimated_days} />
                        </Field>
                    </FieldGroup>

                    <DialogFooter>
                        <DialogClose asChild>
                            <Button variant="outline" type="button">
                                Batal
                            </Button>
                        </DialogClose>
                        <Button type="submit" disabled={form.processing}>
                            {form.processing ? "Menyimpan..." : "Tambah"}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    );
};
