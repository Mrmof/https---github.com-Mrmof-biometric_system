import { Link, Head } from "@inertiajs/react";
import { PageProps } from "@/types";
import { Button } from "@/Components/ui/button";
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
        .string({ required_error: "Level is required" })
        .min(1, "Level is required"),
    phoneNumber: z
        .string({ required_error: "Level is required" })
        .min(1, "Level is required"),
});

export default function Welcome({ auth }: PageProps) {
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
            phoneNumber: "",
        },
    });

    // 2. Define a submit handler.
    function onSubmit(values: z.infer<typeof formSchema>) {
        // Do something with the form values.
        // ✅ This will be type-safe and validated.
        console.log(values);
    }
    return (
        <>
            <Head title="Welcome" />
            <div className="min-h-screen bg-[#F9FAFC] relative">
                <div className="h-screen bg-[url('/images/image1.jpg')] bg-contain bg-no-repeat bg-[center_bottom_8rem]"></div>
                <div className="h-screen w-full flex items-center justify-center absolute top-0 pt-[7rem]">
                    <div className="max-w-2xl w-full h-[150px] rounded-xl bg-[rgb(187,232,252,0.7)] backdrop-blur-sm flex flex-col justify-center items-center gap-4">
                        <h1 className="text-black text-center text-3xl font-bold">
                            Take Attendance
                        </h1>
                        <div className="flex gap-4">
                            <Link href="/register">
                                <Button className="min-w-[10rem] bg-black/70 ">
                                    New User
                                </Button>
                            </Link>
                            
                            <Link href="/login">
                                <Button className="capitalize bg-black/70 ">
                                    Already have an Account
                                </Button>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}
