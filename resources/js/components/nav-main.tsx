import { Link } from "@inertiajs/react";
import {
    SidebarGroup,
    SidebarGroupLabel,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from "@/components/ui/sidebar";
import { useCurrentUrl } from "@/hooks/use-current-url";
import type { NavItem } from "@/types";

export function NavMain({ items }: { items: NavItem[] }) {
    const { isCurrentUrl } = useCurrentUrl();

    return (
        <SidebarGroup className="px-2 py-0">
            <SidebarGroupLabel className="font-bold text-white uppercase tracking-wider">
                Main Menu
            </SidebarGroupLabel>
            <SidebarMenu>
                {items.map((item) => {
                    const isLogout = item.title === "Log out";
                    const Icon = item.icon;

                    return (
                        <SidebarMenuItem
                            key={item.title}
                            className="font-semibold"
                        >
                            <SidebarMenuButton
                                asChild
                                isActive={isCurrentUrl(item.href)}
                                tooltip={{ children: item.title }}
                                className={
                                    isLogout
                                        ? "text-red-500! hover:text-red-400! active:text-red-400! [&_svg]:text-red-500! hover:[&_svg]:text-red-400!"
                                        : "hover:text-white! hover:[&_svg]:text-white!"
                                }
                            >
                                <Link
                                    href={item.href}
                                    method={isLogout ? "post" : "get"}
                                    as={isLogout ? "button" : "a"}
                                    prefetch={!isLogout}
                                    className="hover:cursor-pointer"
                                >
                                    {Icon && <Icon />}
                                    <span>{item.title}</span>
                                </Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>
                    );
                })}
            </SidebarMenu>
        </SidebarGroup>
    );
}
