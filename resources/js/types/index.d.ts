export interface User {
    id: number;
    name: string;
    email: string;
    email_verified_at?: string;
}

export type PageProps<
    T extends Record<string, unknown> = Record<string, unknown>,
> = T & {
    auth: {
        user: User;
    };
};

export interface Post {
    id: number;
    user_id: number;
    title: string;
    body: string;
    status: PostStatus;
    created_at: string;
    updated_at: string;
    deleted_at: string | null;
    user: User; // Assuming a Post has a user relationship
    tags: any[]; // You might want to define a Tag interface later
    images: any[]; // You might want to define a PostImage interface later
}
