import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head } from "@inertiajs/react";
import { PageProps } from "@/types";
import {
    Card,
    CardContent,
    CardDescription,
    CardFooter,
    CardHeader,
    CardTitle,
} from "@/Components/ui/card";
import { Input } from "@/Components/ui/input";
import { Label } from "@/Components/ui/label";
import { Button } from "@/Components/ui/button";
import { Course, CourseTable } from "@/Components/course-table";


export default function Dashboard({ auth, courses }: PageProps) {
    console.log(courses);
    return (
        <AuthenticatedLayout user={auth.user} title="Dashboard">
            <Head title="Dashboard" />

            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-16">
                    <div className="grid grid-cols-12 gap-4 mt-4">
                        <div className="col-span-9 bg-white rounded-xl p-4">
                            <h1 className="font-semibold text-2xl text-neutral-600">
                                Courses
                            </h1>
                            <CourseTable user={auth.user} courses={courses as Course[]} />
                        </div>
                        <div className="col-span-3">
                            <Card className="w-full">
                                <CardHeader>
                                    <CardTitle>Profile Detail</CardTitle>
                                </CardHeader>
                                <CardContent>
                                    <form>
                                        <div className="grid w-full items-center gap-4">
                                            <div className="flex flex-col space-y-1.5">
                                                <Label htmlFor="name">
                                                    Full Name:
                                                </Label>
                                                <Input
                                                    readOnly
                                                    value={auth.user.fullname}
                                                />
                                            </div>
                                            <div className="flex flex-col space-y-1.5">
                                                <Label htmlFor="name">
                                                    Matric Number:
                                                </Label>
                                                <Input
                                                    readOnly
                                                    value={
                                                        auth.user.matric_number
                                                    }
                                                />
                                            </div>
                                            <div className="flex flex-col space-y-1.5">
                                                <Label htmlFor="name">
                                                    Department:
                                                </Label>
                                                <Input
                                                    readOnly
                                                    value={auth.user.department}
                                                />
                                            </div>
                                            <div className="flex flex-col space-y-1.5">
                                                <Label htmlFor="name">
                                                    Faculty:
                                                </Label>
                                                <Input
                                                    readOnly
                                                    value={auth.user.faculty}
                                                />
                                            </div>
                                            <div className="flex flex-col space-y-1.5">
                                                <Label htmlFor="name">
                                                    Level:
                                                </Label>
                                                <Input
                                                    readOnly
                                                    value={auth.user.level}
                                                />
                                            </div>
                                        </div>
                                    </form>
                                </CardContent>
                            </Card>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
