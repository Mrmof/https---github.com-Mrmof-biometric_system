import * as React from "react";
import {
    CaretSortIcon,
    ChevronDownIcon,
    DotsHorizontalIcon,
} from "@radix-ui/react-icons";
import {
    ColumnDef,
    ColumnFiltersState,
    SortingState,
    VisibilityState,
    flexRender,
    getCoreRowModel,
    getFilteredRowModel,
    getPaginationRowModel,
    getSortedRowModel,
    useReactTable,
} from "@tanstack/react-table";

import { Button } from "@/Components/ui/button";
import { Input } from "@/Components/ui/input";
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from "@/Components/ui/table";
import {
    Dialog,
    DialogContent,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from "@/Components/ui/dialog";
import {
    beginCapture,
    beginEnrollment,
    clearCapture,
    serverEnroll,
    beginIdentification,
    captureForIdentify,
    serverIdentify,
} from "@/lib/fingerprint";
import { User } from "@/types";
import { FiExternalLink } from "react-icons/fi";
import { Link } from "@inertiajs/react";

export type Course = {
    id: string;
    code: string;
    title: string;
    type: string;
    unit: number;
};

export function CourseTable({
    courses,
    user,
}: {
    courses: Course[];
    user: User;
}) {
    const columns: ColumnDef<Course>[] = [
        {
            accessorKey: "code",
            header: "Course Code",
            cell: ({ row }) => (
                <div className="capitalize">{row.getValue("code")}</div>
            ),
        },
        {
            accessorKey: "title",
            header: ({ column }) => {
                return (
                    <Button
                        variant="ghost"
                        onClick={() =>
                            column.toggleSorting(column.getIsSorted() === "asc")
                        }
                    >
                        Course Title
                        <CaretSortIcon className="ml-2 h-4 w-4" />
                    </Button>
                );
            },
            cell: ({ row }) => <div className="">{row.getValue("title")}</div>,
        },
        {
            accessorKey: "unit",
            header: "Course Unit",
            cell: ({ row }) => (
                <div className="capitalize">{row.getValue("unit")}</div>
            ),
        },
        {
            accessorKey: "type",
            header: "Course Type",
            cell: ({ row }) => (
                <div className="capitalize">{row.getValue("type")}</div>
            ),
        },
        {
            id: "actions",
            enableHiding: false,
            cell: ({ row }) => {
                const course = row.original;

                return (
                    <div className="flex items-center gap-2">
                        <Link
                            href={`/attendance/${course.id}`}
                            className="text-gray-500 border rounded-md size-8 flex items-center justify-center"
                        >
                            <FiExternalLink className="text-xl" />
                        </Link>
                        <Dialog>
                            <DialogTrigger asChild>
                                <Button size="sm" className="text-[10px]">
                                    Mark Attendance
                                </Button>
                            </DialogTrigger>
                            <DialogContent className="sm:max-w-xl max-h-[90vh] overflow-y-auto">
                                <DialogHeader>
                                    <DialogTitle>
                                        Identity Verification
                                    </DialogTitle>
                                </DialogHeader>
                                <section className="bg-white p-10 mt-4 rounded-xl hidden">
                                    {/* Create Enrolment Section */}
                                    <div className="" id="createEnrollment">
                                        <div
                                            className="modal-dialog modal-lg"
                                            role="document"
                                        >
                                            <div className="modal-content">
                                                <div className="modal-body">
                                                    <form
                                                        action="#"
                                                        onSubmit={() => {
                                                            return false;
                                                        }}
                                                        className="flex flex-col gap-4"
                                                    >
                                                        <div
                                                            id="enrollmentStatusField"
                                                            className="italic text-red-600"
                                                        >
                                                            {/* Enrollment Status will be displayed Here */}
                                                        </div>
                                                        <div className="">
                                                            <div className="flex flex-col gap-2">
                                                                <label
                                                                    htmlFor="enrollReaderSelect"
                                                                    className=""
                                                                >
                                                                    Choose
                                                                    Fingerprint
                                                                    Reader
                                                                </label>
                                                                <select
                                                                    name="readerSelect"
                                                                    id="enrollReaderSelect"
                                                                    className="border py-2 outline-none px-3"
                                                                    onClick={
                                                                        beginEnrollment
                                                                    }
                                                                >
                                                                    <option
                                                                        selected
                                                                    >
                                                                        Select
                                                                        Fingerprint
                                                                        Reader
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div className="">
                                                            <input
                                                                id="userID"
                                                                type="hidden"
                                                                className="form-control"
                                                                value={''}
                                                                required
                                                            />
                                                        </div>
                                                        <div className="grid md:grid-cols-2">
                                                            <div className="space-y-2">
                                                                <p className="">
                                                                    Capture
                                                                    Index Finger
                                                                </p>

                                                                <div
                                                                    id="indexFingers"
                                                                    className="flex *:border *:rounded-xl *:p-4 gap-4"
                                                                >
                                                                    <div
                                                                        id="indexfinger1"
                                                                        className=""
                                                                    >
                                                                        <span
                                                                            className="icon icon-indexfinger-not-enrolled"
                                                                            title="not_enrolled"
                                                                        ></span>
                                                                    </div>
                                                                    <div
                                                                        id="indexfinger2"
                                                                        className=""
                                                                    >
                                                                        <span
                                                                            className="icon icon-indexfinger-not-enrolled"
                                                                            title="not_enrolled"
                                                                        ></span>
                                                                    </div>
                                                                    <div
                                                                        id="indexfinger3"
                                                                        className=""
                                                                    >
                                                                        <span
                                                                            className="icon icon-indexfinger-not-enrolled"
                                                                            title="not_enrolled"
                                                                        ></span>
                                                                    </div>
                                                                    <div
                                                                        id="indexfinger4"
                                                                        className=""
                                                                    >
                                                                        <span
                                                                            className="icon icon-indexfinger-not-enrolled"
                                                                            title="not_enrolled"
                                                                        ></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div className="space-y-2">
                                                                <p className="">
                                                                    Capture
                                                                    Middle
                                                                    Finger
                                                                </p>

                                                                <div
                                                                    id="middleFingers"
                                                                    className="flex *:border *:rounded-xl *:p-4 gap-4"
                                                                >
                                                                    <div
                                                                        id="middleFinger1"
                                                                        className=""
                                                                    >
                                                                        <span
                                                                            className="icon icon-middlefinger-not-enrolled"
                                                                            title="not_enrolled"
                                                                        ></span>
                                                                    </div>
                                                                    <div
                                                                        id="middleFinger2"
                                                                        className=""
                                                                    >
                                                                        <span
                                                                            className="icon icon-middlefinger-not-enrolled"
                                                                            title="not_enrolled"
                                                                        ></span>
                                                                    </div>
                                                                    <div
                                                                        id="middleFinger3"
                                                                        className=""
                                                                    >
                                                                        <span
                                                                            className="icon icon-middlefinger-not-enrolled"
                                                                            title="not_enrolled"
                                                                        ></span>
                                                                    </div>
                                                                    <div
                                                                        id="middleFinger4"
                                                                        className=""
                                                                        value="true"
                                                                    >
                                                                        <span
                                                                            className="icon icon-middlefinger-not-enrolled"
                                                                            title="not_enrolled"
                                                                        ></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div className="flex gap-4 mt-3">
                                                            <Button
                                                                type="button"
                                                                onClick={
                                                                    beginCapture
                                                                }
                                                                className="bg-black/70"
                                                            >
                                                                Start Capture
                                                            </Button>
                                                            <Button
                                                                type="button"
                                                                onClick={
                                                                    serverEnroll
                                                                }
                                                                className="bg-black/70"
                                                            >
                                                                Enroll
                                                            </Button>

                                                            <Button
                                                                onClick={
                                                                    clearCapture
                                                                }
                                                                variant="outline"
                                                                type="button"
                                                            >
                                                                Clear
                                                            </Button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                                <section className="bg-white">
                                    <div className="" id="verifyIdentity">
                                        <div
                                            className="modal-dialog modal-lg"
                                            role="document"
                                        >
                                            <div className="modal-content">
                                                <div className="modal-body">
                                                    <form
                                                        action="#"
                                                        onSubmit={() => {
                                                            return false;
                                                        }}
                                                        className="flex flex-col gap-4"
                                                    >
                                                        <div
                                                            id="verifyIdentityStatusField"
                                                            className="italic text-red-600"
                                                        >
                                                            {/* Enrollment Status will be displayed Here */}
                                                        </div>
                                                        <div className="">
                                                            <div className="flex flex-col gap-2">
                                                                <label
                                                                    htmlFor="verifyReaderSelect"
                                                                    className=""
                                                                >
                                                                    Choose
                                                                    Fingerprint
                                                                    Reader
                                                                </label>
                                                                <select
                                                                    name="readerSelect"
                                                                    id="verifyReaderSelect"
                                                                    className="border py-2 outline-none px-3"
                                                                    onClick={
                                                                        beginIdentification
                                                                    }
                                                                >
                                                                    <option
                                                                        selected
                                                                    >
                                                                        Select
                                                                        Fingerprint
                                                                        Reader
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div className="">
                                                            <input
                                                                id="userIDVerify"
                                                                type="hidden"
                                                                className="form-control"
                                                                value={user?.id}
                                                                required
                                                            />
                                                        </div>
                                                        <div className="grid">
                                                            <p className="text-center">
                                                                Capture
                                                                Verification
                                                                Finger
                                                            </p>

                                                            <div
                                                                id="verificationFingers"
                                                                className="flex justify-center mt-3"
                                                            >
                                                                <div
                                                                    id="verificationFinger"
                                                                    className="border rounded-xl p-4"
                                                                >
                                                                    <span
                                                                        className="icon icon-indexfinger-not-enrolled"
                                                                        title="not_enrolled"
                                                                    ></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div className="flex justify-center gap-4 mt-3">
                                                            <Button
                                                                type="button"
                                                                onClick={
                                                                    captureForIdentify
                                                                }
                                                                className="bg-black/70"
                                                            >
                                                                Start Capture
                                                            </Button>
                                                            <Button
                                                                type="button"
                                                                onClick={() =>
                                                                    serverIdentify(
                                                                        course.id
                                                                    )
                                                                }
                                                                className="bg-black/70"
                                                            >
                                                                Identify
                                                            </Button>

                                                            <Button
                                                                onClick={
                                                                    clearCapture
                                                                }
                                                                variant="outline"
                                                                type="button"
                                                            >
                                                                Clear
                                                            </Button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </DialogContent>
                        </Dialog>
                    </div>
                );
            },
        },
    ];

    const [sorting, setSorting] = React.useState<SortingState>([]);
    const [columnFilters, setColumnFilters] =
        React.useState<ColumnFiltersState>([]);
    const [columnVisibility, setColumnVisibility] =
        React.useState<VisibilityState>({});
    const [rowSelection, setRowSelection] = React.useState({});

    const table = useReactTable({
        data: courses,
        columns,
        onSortingChange: setSorting,
        onColumnFiltersChange: setColumnFilters,
        getCoreRowModel: getCoreRowModel(),
        getPaginationRowModel: getPaginationRowModel(),
        getSortedRowModel: getSortedRowModel(),
        getFilteredRowModel: getFilteredRowModel(),
        onColumnVisibilityChange: setColumnVisibility,
        onRowSelectionChange: setRowSelection,
        state: {
            sorting,
            columnFilters,
            columnVisibility,
            rowSelection,
        },
    });

    return (
        <div className="w-full">
            <div className="flex items-center py-4">
                <Input
                    placeholder="Filter course name..."
                    value={
                        (table
                            .getColumn("title")
                            ?.getFilterValue() as string) ?? ""
                    }
                    onChange={(event) =>
                        table
                            .getColumn("title")
                            ?.setFilterValue(event.target.value)
                    }
                    className="max-w-sm"
                />
            </div>
            <div className="rounded-md border">
                <Table>
                    <TableHeader>
                        {table.getHeaderGroups().map((headerGroup) => (
                            <TableRow key={headerGroup.id}>
                                {headerGroup.headers.map((header) => {
                                    return (
                                        <TableHead key={header.id}>
                                            {header.isPlaceholder
                                                ? null
                                                : flexRender(
                                                      header.column.columnDef
                                                          .header,
                                                      header.getContext()
                                                  )}
                                        </TableHead>
                                    );
                                })}
                            </TableRow>
                        ))}
                    </TableHeader>
                    <TableBody>
                        {table.getRowModel().rows?.length ? (
                            table.getRowModel().rows.map((row) => (
                                <TableRow
                                    key={row.id}
                                    data-state={
                                        row.getIsSelected() && "selected"
                                    }
                                >
                                    {row.getVisibleCells().map((cell) => (
                                        <TableCell key={cell.id}>
                                            {flexRender(
                                                cell.column.columnDef.cell,
                                                cell.getContext()
                                            )}
                                        </TableCell>
                                    ))}
                                </TableRow>
                            ))
                        ) : (
                            <TableRow>
                                <TableCell
                                    colSpan={columns.length}
                                    className="h-24 text-center"
                                >
                                    No results.
                                </TableCell>
                            </TableRow>
                        )}
                    </TableBody>
                </Table>
            </div>
        </div>
    );
}
