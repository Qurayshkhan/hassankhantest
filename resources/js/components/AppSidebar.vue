<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { BookOpen, Building, FolderGit2, LayoutGrid, PackageQuestionMark, Percent, ScrollText, Upload, WrenchOff } from '@lucide/vue';
import AppLogo from '@/components/AppLogo.vue';
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { companies, dashboard, deliveryChallans, invoices, invoicesPra, quotations, ses } from '@/routes';
import type { NavItem } from '@/types';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'Companies',
        href: companies(),
        icon: Building,
    },
    {
        title: 'Qoutations',
        href: quotations(),
        icon: PackageQuestionMark,
    },
    {
        title: 'Delivery Challans',
        href: deliveryChallans(),
        icon: ScrollText,
    },
    {
        title: 'Invoices 18% GST',
        href: invoices(),
        icon: Percent
    },
    {
        title: 'Invoice PRA 16% GST',
        href: invoicesPra(),
        icon: Percent,
    },
    {
        title: 'Ses Documents',
        href: ses(),
        icon: WrenchOff,
    },
    {
        title: 'Imports',
        href: '/imports',
        icon: Upload,
    },
];

const footerNavItems: NavItem[] = [
    {
        title: 'Repository',
        href: 'https://github.com/laravel/vue-starter-kit',
        icon: FolderGit2,
    },
    {
        title: 'Documentation',
        href: 'https://laravel.com/docs/starter-kits#vue',
        icon: BookOpen,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child
                        class="h-auto min-h-14 py-1 group-data-[collapsible=icon]:!size-8 group-data-[collapsible=icon]:!p-0">
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <!-- <NavFooter :items="footerNavItems" /> -->
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
