export interface User {
  id: number;
  email: string;
  roles: string[];
  permissions: Record<string, string>;
}
