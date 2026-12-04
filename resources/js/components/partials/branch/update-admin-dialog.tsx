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
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/components/ui/select";
import { Field, FieldGroup } from "@/components/ui/field";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Button } from "@/components/ui/button";
import { useForm } from "@inertiajs/react";
import { toast } from "sonner";
import { SubmitEventHandler, useEffect, useState } from "react";
import { update } from "@/routes/admin";
import InputError from "@/components/input-error";
import { BranchType, UserType } from "@/types/data-types";
import { Badge } from "@/components/ui/badge";
import { SquarePen } from "lucide-react";

export const UpdateAdminDialog = ({
    admin,
    branches,
}: {
    admin: UserType;
    branches: BranchType[];
}) => {
    const [isOpen, setIsOpen] = useState(false);

    const form = useForm({
        branch_id: admin.branch.id,
    });

    const handleSubmit: SubmitEventHandler<HTMLFormElement> = (e) => {
        e.preventDefault();

        form.patch(update.url(admin.id), {
            onSuccess: () => {
                toast.success(
                    `Cabang Operasional ${admin.name} berhasil diperbarui.`,
                );

                setIsOpen(false);
            },
            onError: (errors) => {
                console.log("Validation Errors:", errors);
                toast.error(`Gagal memperbarui data Cabang ${admin.name}.`);
            },
        });
    };

    return (
        <Dialog open={isOpen} onOpenChange={setIsOpen}>
            <DialogTrigger asChild>
                <Button size="icon" variant="warning">
                    <SquarePen />
                </Button>
            </DialogTrigger>

            <DialogContent>
                <form onSubmit={handleSubmit} className="flex flex-col gap-4">
                    <DialogHeader>
                        <DialogTitle>Edit Admin</DialogTitle>
                        <DialogDescription>
                            Mengubah Cabang Operasional Admin.
                        </DialogDescription>
                    </DialogHeader>

                    <FieldGroup>
                        <Field data-invalid={!!form.errors.branch_id}>
                            <Label htmlFor="branch_id">
                                Cabang Operasional
                            </Label>
                            <Select
                                value={String(form.data.branch_id)}
                                onValueChange={(value) =>
                                    form.setData("branch_id", Number(value))
                                }
                                aria-invalid={!!form.errors.branch_id}
                            >
                                <SelectTrigger
                                    id="branch_id"
                                    className="w-full"
                                >
                                    <SelectValue placeholder="Pilih Cabang..." />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectGroup>
                                        {branches.map((branch) => (
                                            <SelectItem
                                                key={branch.id}
                                                value={String(branch.id)}
                                            >
                                                {`Cabang ${branch.name}`}

                                                {!branch.status && (
                                                    <Badge className="bg-red-50 text-xs text-red-700 dark:bg-red-950 dark:text-red-300">
                                                        Nonaktif
                                                    </Badge>
                                                )}
                                            </SelectItem>
                                        ))}
                                    </SelectGroup>
                                </SelectContent>
                            </Select>
                            <InputError message={form.errors.branch_id} />
                        </Field>
                    </FieldGroup>

                    <DialogFooter>
                        <DialogClose asChild>
                            <Button variant="outline" type="button">
                                Batal
                            </Button>
                        </DialogClose>
                        <Button type="submit" disabled={form.processing}>
                            {form.processing ? "Menyimpan..." : "Simpan"}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    );
};
