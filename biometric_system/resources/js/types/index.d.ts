export interface User {
    id: number;
    name: string;
    fullname: string;
    department: string;
    faculty: string;
    level: number;
    matric_number: string;
    email: string;
    email_verified_at: string;
}

export type PageProps<T extends Record<string, unknown> = Record<string, unknown>> = T & {
    auth: {
        user: User;
    };
};
