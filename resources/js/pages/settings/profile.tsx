import { Form, Head, usePage } from "@inertiajs/react";
import { Link } from "@inertiajs/react";
import ProfileController from "@/actions/App/Http/Controllers/Settings/ProfileController";
import DeleteUser from "@/components/delete-user";
import Heading from "@/components/heading";
import InputError from "@/components/input-error";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { edit } from "@/routes/profile";
import type { Auth } from "@/types";
import { send } from "@/routes/verification";
import { Field } from "@/components/ui/field";

type PageProps = {
    auth: Auth;
};

export default function Profile({
    mustVerifyEmail,
    status,
}: {
    mustVerifyEmail: boolean;
    status?: string;
}) {
    const { auth } = usePage<PageProps>().props;

    return (
        <>
            <Head title="Profile settings" />

            <h1 className="sr-only">Profile settings</h1>

            <div className="space-y-6">
                <Heading
                    variant="small"
                    title="Profil"
                    description="Edit nama pengguna, nama, email, dan nomor teleponmu."
                />

                <Form
                    {...ProfileController.update.form()}
                    options={{
                        preserveScroll: true,
                    }}
                    className="space-y-6"
                >
                    {({ processing, errors }) => (
                        <>
                            <Field data-invalid={!!errors.username}>
                                <Label htmlFor="name">Nama Pengguna</Label>

                                <Input
                                    id="username"
                                    className="mt-1 block w-full"
                                    defaultValue={auth.user.username}
                                    name="username"
                                    autoComplete="username"
                                    placeholder="Nama Pengguna"
                                    aria-invalid={!!errors.username}
                                />

                                <InputError
                                    className="mt-2"
                                    message={errors.username}
                                />
                            </Field>

                            <Field data-invalid={!!errors.name}>
                                <Label htmlFor="name">Nama Lengkap</Label>

                                <Input
                                    id="name"
                                    className="mt-1 block w-full"
                                    defaultValue={auth.user.name}
                                    name="name"
                                    autoComplete="name"
                                    placeholder="Nama Lengkap"
                                    aria-invalid={!!errors.username}
                                />

                                <InputError
                                    className="mt-2"
                                    message={errors.name}
                                />
                            </Field>

                            <Field data-invalid={!!errors.email}>
                                <Label htmlFor="email">Email</Label>

                                <Input
                                    id="email"
                                    type="email"
                                    className="mt-1 block w-full"
                                    defaultValue={auth.user.email}
                                    name="email"
                                    autoComplete="email"
                                    placeholder="Email"
                                    aria-invalid={!!errors.email}
                                />

                                <InputError
                                    className="mt-2"
                                    message={errors.email}
                                />
                            </Field>

                            <Field data-invalid={!!errors.phone_number}>
                                <Label htmlFor="name">No. Telepon</Label>

                                <Input
                                    id="phone_number"
                                    className="mt-1 block w-full"
                                    defaultValue={auth.user.phone_number}
                                    name="phone_number"
                                    autoComplete="phone_number"
                                    placeholder="6285178555328"
                                    aria-invalid={!!errors.phone_number}
                                />

                                <InputError
                                    className="mt-2"
                                    message={errors.phone_number}
                                />
                            </Field>

                            {/* {mustVerifyEmail &&
                                auth.user.email_verified_at === null && (
                                    <div>
                                        <p className="-mt-4 text-sm text-muted-foreground">
                                            Your email address is unverified.{" "}
                                            <Link
                                                href={send()}
                                                as="button"
                                                className="text-foreground underline decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:decoration-current! dark:decoration-neutral-500"
                                            >
                                                Click here to re-send the
                                                verification email.
                                            </Link>
                                        </p>

                                        {status ===
                                            "verification-link-sent" && (
                                            <div className="mt-2 text-sm font-medium text-green-600">
                                                A new verification link has been
                                                sent to your email address.
                                            </div>
                                        )}
                                    </div>
                                )} */}

                            <div className="flex items-center gap-4">
                                <Button
                                    disabled={processing}
                                    data-test="update-profile-button"
                                >
                                    Simpan
                                </Button>
                            </div>
                        </>
                    )}
                </Form>
            </div>

            {/* <DeleteUser /> */}
        </>
    );
}

Profile.layout = {
    breadcrumbs: [
        {
            title: "Pengaturan Profil",
            href: edit(),
        },
    ],
};
