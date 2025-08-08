import React from 'react';
import { Head, Link } from '@inertiajs/react';
import { ShoppingBag, Users, Store, Zap, MessageCircle, Tag, Shield, Clock } from 'lucide-react';
import { Button } from '@/components/ui/button';

interface Props {
    branches?: Array<{
        id: number;
        name: string;
        status: string;
    }>;
    categories?: Array<{
        id: number;
        name: string;
        slug?: string;
        children_count?: number;
    }>;
    stats?: {
        totalProducts: number;
        totalCategories: number;
        totalBranches: number;
        totalOrders: number;
    };
    branchWarning?: string;
    auth?: {
        user?: {
            name: string;
            email: string;
            role?: {
                name: string;
                display_name: string;
            };
        };
    };
    [key: string]: unknown;
}

export default function Welcome({ branches = [], categories = [], stats, branchWarning, auth }: Props) {
    const features = [
        {
            icon: ShoppingBag,
            title: 'Produk Berkualitas',
            description: 'Ribuan produk dari berbagai kategori dengan kualitas terjamin dan harga kompetitif.'
        },
        {
            icon: Store,
            title: 'Multi Cabang',
            description: 'Tersedia di berbagai kota dengan sistem manajemen cabang yang terintegrasi.'
        },
        {
            icon: Zap,
            title: 'Flash Sale',
            description: 'Dapatkan diskon fantastis pada produk pilihan dalam waktu terbatas.'
        },
        {
            icon: Users,
            title: 'Multi Role User',
            description: 'Sistem user yang lengkap untuk Customer, Admin, Superadmin, dan Karyawan.'
        },
        {
            icon: MessageCircle,
            title: 'Live Chat',
            description: 'Konsultasi langsung dengan customer service untuk bantuan yang lebih baik.'
        },
        {
            icon: Tag,
            title: 'Diskon Varian',
            description: 'Sistem diskon fleksibel yang dapat diterapkan pada varian produk tertentu.'
        },
        {
            icon: Shield,
            title: 'Barcode Scanner',
            description: 'Sistem picking order dengan teknologi barcode untuk akurasi tinggi.'
        },
        {
            icon: Clock,
            title: 'Real-time Updates',
            description: 'Status pesanan dan inventory yang selalu update secara real-time.'
        }
    ];

    return (
        <>
            <Head title="🛍️ Modern E-Commerce - Belanja Online Terpercaya" />
            
            <div className="min-h-screen bg-gradient-to-br from-green-50 via-white to-emerald-50">
                {/* Header */}
                <header className="bg-white/80 backdrop-blur-sm border-b border-green-100 sticky top-0 z-50">
                    <div className="container mx-auto px-4 py-4">
                        <div className="flex justify-between items-center">
                            <div className="flex items-center space-x-3">
                                <div className="w-10 h-10 bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl flex items-center justify-center">
                                    <ShoppingBag className="text-white w-6 h-6" />
                                </div>
                                <div>
                                    <h1 className="text-xl font-bold text-gray-900">EcoMart</h1>
                                    <p className="text-xs text-green-600">Modern E-Commerce</p>
                                </div>
                            </div>
                            
                            <div className="flex items-center space-x-3">
                                {auth?.user ? (
                                    <div className="flex items-center space-x-4">
                                        <span className="text-sm text-gray-700">
                                            👋 Halo, {auth.user.name}
                                        </span>
                                        <Link href="/dashboard">
                                            <Button className="bg-green-600 hover:bg-green-700">
                                                Dashboard
                                            </Button>
                                        </Link>
                                    </div>
                                ) : (
                                    <>
                                        <Link href="/login">
                                            <Button variant="outline" className="border-green-500 text-green-600 hover:bg-green-50">
                                                Masuk
                                            </Button>
                                        </Link>
                                        <Link href="/register">
                                            <Button className="bg-green-600 hover:bg-green-700">
                                                Daftar
                                            </Button>
                                        </Link>
                                    </>
                                )}
                            </div>
                        </div>
                    </div>
                </header>

                {/* Branch Warning */}
                {branchWarning && (
                    <div className="bg-amber-100 border border-amber-200 text-amber-800 px-4 py-3">
                        <div className="container mx-auto">
                            <p className="text-sm">⚠️ {branchWarning}</p>
                        </div>
                    </div>
                )}

                {/* Hero Section */}
                <section className="container mx-auto px-4 py-16">
                    <div className="text-center max-w-4xl mx-auto">
                        <h1 className="text-5xl font-bold text-gray-900 mb-6">
                            🛍️ <span className="text-green-600">EcoMart</span> - E-Commerce Modern
                        </h1>
                        <p className="text-xl text-gray-600 mb-8 leading-relaxed">
                            Platform e-commerce dengan teknologi terdepan, mendukung multi-role pengguna, 
                            manajemen cabang terintegrasi, dan fitur-fitur canggih untuk pengalaman belanja yang luar biasa.
                        </p>
                        
                        {stats && (
                            <div className="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
                                <div className="bg-white rounded-xl p-6 shadow-sm border border-green-100">
                                    <div className="text-3xl font-bold text-green-600">{stats.totalProducts}+</div>
                                    <div className="text-sm text-gray-600">Produk Aktif</div>
                                </div>
                                <div className="bg-white rounded-xl p-6 shadow-sm border border-green-100">
                                    <div className="text-3xl font-bold text-green-600">{stats.totalCategories}</div>
                                    <div className="text-sm text-gray-600">Kategori</div>
                                </div>
                                <div className="bg-white rounded-xl p-6 shadow-sm border border-green-100">
                                    <div className="text-3xl font-bold text-green-600">{stats.totalBranches}</div>
                                    <div className="text-sm text-gray-600">Cabang</div>
                                </div>
                                <div className="bg-white rounded-xl p-6 shadow-sm border border-green-100">
                                    <div className="text-3xl font-bold text-green-600">{stats.totalOrders}</div>
                                    <div className="text-sm text-gray-600">Pesanan</div>
                                </div>
                            </div>
                        )}

                        <div className="flex flex-col sm:flex-row justify-center gap-4 mb-12">
                            <Link href="/dashboard">
                                <Button size="lg" className="bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white px-8 py-3">
                                    🚀 Mulai Berbelanja
                                </Button>
                            </Link>
                            <Link href="/flash-sales">
                                <Button size="lg" variant="outline" className="border-green-500 text-green-600 hover:bg-green-50 px-8 py-3">
                                    ⚡ Lihat Flash Sale
                                </Button>
                            </Link>
                        </div>
                    </div>
                </section>

                {/* Features Grid */}
                <section className="container mx-auto px-4 py-16">
                    <div className="text-center mb-12">
                        <h2 className="text-3xl font-bold text-gray-900 mb-4">🌟 Fitur Unggulan</h2>
                        <p className="text-lg text-gray-600">Teknologi modern untuk pengalaman e-commerce terbaik</p>
                    </div>
                    
                    <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                        {features.map((feature, index) => (
                            <div key={index} className="bg-white rounded-xl p-6 shadow-sm border border-green-100 hover:shadow-lg transition-shadow">
                                <div className="w-12 h-12 bg-gradient-to-r from-green-100 to-emerald-100 rounded-lg flex items-center justify-center mb-4">
                                    <feature.icon className="text-green-600 w-6 h-6" />
                                </div>
                                <h3 className="text-lg font-semibold text-gray-900 mb-2">{feature.title}</h3>
                                <p className="text-gray-600 text-sm leading-relaxed">{feature.description}</p>
                            </div>
                        ))}
                    </div>
                </section>

                {/* Categories Preview */}
                {categories.length > 0 && (
                    <section className="container mx-auto px-4 py-16">
                        <div className="text-center mb-12">
                            <h2 className="text-3xl font-bold text-gray-900 mb-4">📂 Kategori Populer</h2>
                            <p className="text-lg text-gray-600">Jelajahi berbagai kategori produk pilihan</p>
                        </div>
                        
                        <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                            {categories.slice(0, 4).map((category) => (
                                <Link key={category.id} href={`/category/${category.slug || category.name.toLowerCase()}`}>
                                    <div className="bg-white rounded-xl p-6 shadow-sm border border-green-100 hover:shadow-lg hover:border-green-300 transition-all cursor-pointer group">
                                        <div className="text-center">
                                            <div className="w-16 h-16 bg-gradient-to-r from-green-100 to-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                                                <ShoppingBag className="text-green-600 w-8 h-8" />
                                            </div>
                                            <h3 className="text-lg font-semibold text-gray-900 mb-2 group-hover:text-green-600 transition-colors">
                                                {category.name}
                                            </h3>
                                            <p className="text-sm text-gray-500">
                                                {category.children_count || 0} subkategori
                                            </p>
                                        </div>
                                    </div>
                                </Link>
                            ))}
                        </div>
                    </section>
                )}

                {/* Branches */}
                {branches.length > 0 && (
                    <section className="container mx-auto px-4 py-16">
                        <div className="text-center mb-12">
                            <h2 className="text-3xl font-bold text-gray-900 mb-4">🏪 Cabang Kami</h2>
                            <p className="text-lg text-gray-600">Tersebar di berbagai kota untuk melayani Anda</p>
                        </div>
                        
                        <div className="grid md:grid-cols-3 gap-6">
                            {branches.map((branch) => (
                                <div key={branch.id} className="bg-white rounded-xl p-6 shadow-sm border border-green-100">
                                    <div className="flex items-center justify-between mb-4">
                                        <h3 className="text-lg font-semibold text-gray-900">{branch.name}</h3>
                                        <span className={`px-2 py-1 rounded-full text-xs font-medium ${
                                            branch.status === 'open' 
                                                ? 'bg-green-100 text-green-600' 
                                                : 'bg-red-100 text-red-600'
                                        }`}>
                                            {branch.status === 'open' ? '🟢 Buka' : '🔴 Tutup'}
                                        </span>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </section>
                )}

                {/* User Roles */}
                <section className="bg-gradient-to-r from-green-50 to-emerald-50 py-16">
                    <div className="container mx-auto px-4">
                        <div className="text-center mb-12">
                            <h2 className="text-3xl font-bold text-gray-900 mb-4">👥 Multi-Role System</h2>
                            <p className="text-lg text-gray-600">Platform yang mendukung berbagai peran pengguna</p>
                        </div>
                        
                        <div className="grid md:grid-cols-4 gap-6">
                            <div className="bg-white rounded-xl p-6 text-center shadow-sm border border-green-100">
                                <div className="text-4xl mb-4">👤</div>
                                <h3 className="text-lg font-semibold text-gray-900 mb-2">Customer</h3>
                                <p className="text-sm text-gray-600">Berbelanja dan kelola pesanan</p>
                            </div>
                            <div className="bg-white rounded-xl p-6 text-center shadow-sm border border-green-100">
                                <div className="text-4xl mb-4">👨‍💼</div>
                                <h3 className="text-lg font-semibold text-gray-900 mb-2">Admin</h3>
                                <p className="text-sm text-gray-600">Kelola produk dan kategori</p>
                            </div>
                            <div className="bg-white rounded-xl p-6 text-center shadow-sm border border-green-100">
                                <div className="text-4xl mb-4">👑</div>
                                <h3 className="text-lg font-semibold text-gray-900 mb-2">Super Admin</h3>
                                <p className="text-sm text-gray-600">Akses penuh sistem</p>
                            </div>
                            <div className="bg-white rounded-xl p-6 text-center shadow-sm border border-green-100">
                                <div className="text-4xl mb-4">🏪</div>
                                <h3 className="text-lg font-semibold text-gray-900 mb-2">Store Employee</h3>
                                <p className="text-sm text-gray-600">Picking pesanan & customer service</p>
                            </div>
                        </div>
                    </div>
                </section>

                {/* Footer */}
                <footer className="bg-gray-900 text-white py-16">
                    <div className="container mx-auto px-4">
                        <div className="text-center">
                            <div className="flex items-center justify-center space-x-3 mb-6">
                                <div className="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl flex items-center justify-center">
                                    <ShoppingBag className="text-white w-7 h-7" />
                                </div>
                                <div>
                                    <h3 className="text-2xl font-bold">EcoMart</h3>
                                    <p className="text-green-400 text-sm">Modern E-Commerce Platform</p>
                                </div>
                            </div>
                            <p className="text-gray-400 mb-8">
                                Platform e-commerce modern dengan teknologi terdepan untuk pengalaman belanja yang luar biasa.
                            </p>
                            <div className="flex justify-center space-x-6">
                                <Link href="/about" className="text-gray-400 hover:text-green-400 transition-colors">
                                    Tentang Kami
                                </Link>
                                <Link href="/contact" className="text-gray-400 hover:text-green-400 transition-colors">
                                    Kontak
                                </Link>
                                <Link href="/privacy" className="text-gray-400 hover:text-green-400 transition-colors">
                                    Privacy
                                </Link>
                                <Link href="/terms" className="text-gray-400 hover:text-green-400 transition-colors">
                                    Terms
                                </Link>
                            </div>
                            <div className="border-t border-gray-800 mt-8 pt-8">
                                <p className="text-gray-400 text-sm">
                                    © 2024 EcoMart. All rights reserved. Made with ❤️ in Indonesia
                                </p>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </>
    );
}