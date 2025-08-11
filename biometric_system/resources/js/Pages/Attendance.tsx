import { PageProps } from "@/types";
import React from "react";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head } from "@inertiajs/react";
import { AttendenceTable, Attendance } from "@/Components/ui/attendance-table";
export default function AttendancePage({ auth, attendances }: PageProps) {
    return (
        <AuthenticatedLayout user={auth.user} title="Attendances">
            <Head title="Attendances" />

            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-16">
                    <div className="bg-white p-4 rounded-xl space-y-4">
                        <h1 className="font-semibold text-xl">Course Attendance</h1>
                        <AttendenceTable
                            attendances={attendances as Attendance[]}
                        />
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
