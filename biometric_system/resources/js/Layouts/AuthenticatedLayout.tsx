import { useState, PropsWithChildren, ReactNode } from "react";
import ApplicationLogo from "@/Components/ApplicationLogo";
import Dropdown from "@/Components/Dropdown";
import NavLink from "@/Components/NavLink";
import ResponsiveNavLink from "@/Components/ResponsiveNavLink";
import { Link } from "@inertiajs/react";
import { Button } from "@/Components/ui/button";
import { User } from "@/types";

export default function Authenticated({
    user,
    header,
    title,
    children,
}: PropsWithChildren<{ user: User; header?: ReactNode; title?: string }>) {
    const [showingNavigationDropdown, setShowingNavigationDropdown] =
        useState(false);
    return (
        <div className="min-h-screen bg-[#F9FAFC]">
            <div className="h-20 bg-white shadow-[0_2px_6px_rgba(193,199,208,.4)] px-8 flex items-center justify-between">
                <div className="flex items-center gap-14">
                    <div>
                        <a href="/dashboard">
                            <img
                                src="/images/logo-text.png"
                                alt=""
                                className="w-36"
                            />
                        </a>
                    </div>
                    <h1 className="font-semibold border-l-[1.5px] px-4">
                        {title}
                    </h1>
                </div>
                <div>
                    <Link href={route("logout")} method="post" as="button">
                        <Button variant="secondary">Logout</Button>
                    </Link>
                </div>
            </div>
            <main>{children}</main>
        </div>
    );
}
