import { Link, Head, router } from "@inertiajs/react";
import { PageProps } from "@/types";
import { Button } from "@/Components/ui/button";
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from "@/Components/ui/dialog";
import {
    Form,
    FormControl,
    FormDescription,
    FormField,
    FormItem,
    FormLabel,
    FormMessage,
} from "@/Components/ui/form";
import { Input } from "@/Components/ui/input";
import { zodResolver } from "@hookform/resolvers/zod";
import { useForm } from "react-hook-form";
import { z } from "zod";

const formSchema = z.object({
    fullname: z
        .string({ required_error: "Full name is required" })
        .min(1, "Full name is required"),
    matricNumber: z
        .string({ required_error: "Matric number is required" })
        .min(1, "Matric number is required"),
    department: z
        .string({ required_error: "Department is required" })
        .min(1, "Department is required"),
    faculty: z
        .string({ required_error: "Faculty is required" })
        .min(1, "Faculty is required"),
    level: z
        .string({ required_error: "Level is required" })
        .min(1, "Level is required"),
    email: z
        .string({ required_error: "Email is required" })
        .min(1, "Email is required"),
    password: z
        .string({ required_error: "Password is required" })
        .min(1, "Password is required"),
});

export default function Register({ auth }: PageProps) {
    // 1. Define your form.
    const form = useForm<z.infer<typeof formSchema>>({
        resolver: zodResolver(formSchema),
        defaultValues: {
            fullname: "",
            matricNumber: "",
            department: "",
            faculty: "",
            level: "",
            email: "",
        },
    });

    // 2. Define a submit handler.
    function onSubmit(values: z.infer<typeof formSchema>) {
        router.post(route("register"), values);
    }
    return (
        <>
            <Head title="Welcome" />
            <div className="min-h-screen bg-[#F9FAFC] relative flex justify-center py-32">
                <div className="px-6 py-3 absolute top-0 left-0">
                    <a href="/">
                        <img
                            src="/images/logo-text.png"
                            alt=""
                            className="w-40"
                        />
                    </a>
                </div>
                <div className="bg-white p-6 max-w-md w-full rounded-xl flex flex-col gap-5">
                    <h1 className="font-semibold text-xl">
                        Create your account
                    </h1>
                    <Form {...form}>
                        <form
                            onSubmit={form.handleSubmit(onSubmit)}
                            className="space-y-4 "
                        >
                            <FormField
                                control={form.control}
                                name="fullname"
                                render={({ field }) => (
                                    <FormItem>
                                        <FormLabel>
                                            Full Name (Surname first)
                                        </FormLabel>
                                        <FormControl>
                                            <Input placeholder="" {...field} />
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                )}
                            />
                            <FormField
                                control={form.control}
                                name="matricNumber"
                                render={({ field }) => (
                                    <FormItem>
                                        <FormLabel>
                                            Matriculation Number
                                        </FormLabel>
                                        <FormControl>
                                            <Input placeholder="" {...field} />
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                )}
                            />
                            <FormField
                                control={form.control}
                                name="department"
                                render={({ field }) => (
                                    <FormItem>
                                        <FormLabel>Department</FormLabel>
                                        <FormControl>
                                            <Input placeholder="" {...field} />
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                )}
                            />
                            <FormField
                                control={form.control}
                                name="faculty"
                                render={({ field }) => (
                                    <FormItem>
                                        <FormLabel>Faculty</FormLabel>
                                        <FormControl>
                                            <Input placeholder="" {...field} />
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                )}
                            />
                            <FormField
                                control={form.control}
                                name="level"
                                render={({ field }) => (
                                    <FormItem>
                                        <FormLabel>Level</FormLabel>
                                        <FormControl>
                                            <Input placeholder="" {...field} />
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                )}
                            />
                            <FormField
                                control={form.control}
                                name="email"
                                render={({ field }) => (
                                    <FormItem>
                                        <FormLabel>Email</FormLabel>
                                        <FormControl>
                                            <Input type="email" placeholder="" {...field} />
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                )}
                            />
                            <FormField
                                control={form.control}
                                name="password"
                                render={({ field }) => (
                                    <FormItem>
                                        <FormLabel>Password</FormLabel>
                                        <FormControl>
                                            <Input
                                                type="password"
                                                placeholder="*****"
                                                {...field}
                                            />
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                )}
                            />

                            <Button type="submit">Create Account</Button>
                        </form>
                    </Form>
                </div>
            </div>
        </>
    );
}
