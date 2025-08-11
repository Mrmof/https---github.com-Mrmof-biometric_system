import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head } from "@inertiajs/react";
import { PageProps } from "@/types";
import { useEffect } from "react";
import {
    beginCapture,
    beginEnrollment,
    clearCapture,
    serverEnroll,
    beginIdentification,
    captureForIdentify,
    serverIdentify,
} from "@/lib/fingerprint";
import { Button } from '@/Components/ui/button';

export default function Enroll({ auth }: PageProps) {
    useEffect(() => {
        beginEnrollment();
    }, []);
    console.log(auth)
    return (
        <AuthenticatedLayout user={auth.user} title="Enroll">
            <Head title="Enroll" />

            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-16">
                    <h1 className="font-semibold text-2xl text-neutral-600">
                        Fingerprint Enrollment
                    </h1>
                    <section className="bg-white p-10 mt-4 rounded-xl">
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
                                                        Choose Fingerprint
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
                                                        <option selected>
                                                            Select Fingerprint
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
                                                    value={auth.user.id}
                                                    required
                                                />
                                            </div>
                                            <div className="grid md:grid-cols-2">
                                                <div className="space-y-2">
                                                    <p className="">
                                                        Capture Index Finger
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
                                                        Capture Middle Finger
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
                                                    onClick={beginCapture}
                                                    className="bg-black/70"
                                                >
                                                    Start Capture
                                                </Button>
                                                <Button
                                                    type="button"
                                                    onClick={serverEnroll}
                                                    className="bg-black/70"
                                                >
                                                    Enroll
                                                </Button>

                                                <Button
                                                    onClick={clearCapture}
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
                    <section className="bg-white invisible">
                        {/* Create Enrolment Section */}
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
                                                        Choose Fingerprint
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
                                                        <option selected>
                                                            Select Fingerprint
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
                                                    value={auth.user?.id}
                                                    required
                                                />
                                            </div>
                                            <div className="grid">
                                                <p className="text-center">
                                                    Capture Verification Finger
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
                                                    type="submit"
                                                    onClick={captureForIdentify}
                                                    className="bg-black/70"
                                                >
                                                    Start Capture
                                                </Button>
                                                <Button
                                                    type="submit"
                                                    onClick={serverIdentify}
                                                    className="bg-black/70"
                                                >
                                                    Identify
                                                </Button>

                                                <Button
                                                    onClick={clearCapture}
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
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
