import React from 'react';
import { Head } from '@inertiajs/react';
import { AppShell } from '@/components/app-shell';
import { ShoppingBag, Store, Zap, Tag, TrendingUp, Clock } from 'lucide-react';
import { Button } from '@/components/ui/button';

interface Product {
    id: number;
    name: string;
    slug: string;
    price: number;
    discount_price?: number;
    images?: string[];
    category: {
        name: string;
    };
    branch: {
        name: string;
    };
}

interface FlashSale {
    id: number;
    name: string;
    slug: string;
    start_date: string;
    end_date: string;
    products: Array<{
        id: number;
        flash_price: number;
        original_price: number;
        discount_percentage: number;
        product: Product;
    }>;
}

interface Category {
    id: number;
    name: string;
    slug: string;
    children?: Category[];
}

interface Branch {
    id: number;
    name: string;
    status: string;
    code: string;
}

interface Props {
    branches: Branch[];
    categories: Category[];
    featuredProducts: Product[];
    currentFlashSales: FlashSale[];
    branchWarning?: string;
    stats: {
        totalProducts: number;
        totalCategories: number;
        totalBranches: number;
        totalOrders: number;
    };
    [key: string]: unknown;
}

export default function ECommerceDashboard({ 
    branches, 
    categories, 
    featuredProducts, 
    currentFlashSales, 
    branchWarning, 
    stats 
}: Props) {
    const formatCurrency = (amount: number) => {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR'
        }).format(amount);
    };

    const formatDate = (dateString: string) => {
        return new Date(dateString).toLocaleString('id-ID', {
            day: 'numeric',
            month: 'short',
            hour: '2-digit',
            minute: '2-digit'
        });
    };

    return (
        <AppShell>
            <Head title="🛍️ E-Commerce Dashboard" />
            
            <div className="space-y-8">
                {/* Branch Warning */}
                {branchWarning && (
                    <div className="bg-amber-50 border border-amber-200 rounded-lg p-4">
                        <div className="flex items-center space-x-2">
                            <div className="text-amber-600">⚠️</div>
                            <p className="text-amber-800 text-sm">{branchWarning}</p>
                        </div>
                    </div>
                )}

                {/* Header */}
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-3xl font-bold text-gray-900">🛍️ E-Commerce Dashboard</h1>
                        <p className="text-gray-600 mt-1">Kelola dan pantau aktivitas e-commerce Anda</p>
                    </div>
                </div>

                {/* Stats Cards */}
                <div className="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div className="bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl p-6 text-white">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-green-100 text-sm">Total Produk</p>
                                <p className="text-2xl font-bold">{stats.totalProducts}</p>
                            </div>
                            <ShoppingBag className="w-8 h-8 text-green-200" />
                        </div>
                    </div>
                    
                    <div className="bg-gradient-to-r from-blue-500 to-cyan-500 rounded-xl p-6 text-white">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-blue-100 text-sm">Kategori</p>
                                <p className="text-2xl font-bold">{stats.totalCategories}</p>
                            </div>
                            <Tag className="w-8 h-8 text-blue-200" />
                        </div>
                    </div>
                    
                    <div className="bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl p-6 text-white">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-purple-100 text-sm">Cabang</p>
                                <p className="text-2xl font-bold">{stats.totalBranches}</p>
                            </div>
                            <Store className="w-8 h-8 text-purple-200" />
                        </div>
                    </div>
                    
                    <div className="bg-gradient-to-r from-orange-500 to-red-500 rounded-xl p-6 text-white">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-orange-100 text-sm">Pesanan Saya</p>
                                <p className="text-2xl font-bold">{stats.totalOrders}</p>
                            </div>
                            <TrendingUp className="w-8 h-8 text-orange-200" />
                        </div>
                    </div>
                </div>

                {/* Flash Sales */}
                {currentFlashSales.length > 0 && (
                    <div className="bg-gradient-to-r from-red-50 to-pink-50 rounded-xl p-6 border border-red-100">
                        <div className="flex items-center space-x-2 mb-6">
                            <Zap className="text-red-500 w-6 h-6" />
                            <h2 className="text-2xl font-bold text-gray-900">⚡ Flash Sale Aktif</h2>
                        </div>
                        
                        <div className="space-y-4">
                            {currentFlashSales.map((flashSale) => (
                                <div key={flashSale.id} className="bg-white rounded-lg p-4 border border-red-200">
                                    <div className="flex items-center justify-between mb-4">
                                        <h3 className="text-lg font-semibold text-gray-900">{flashSale.name}</h3>
                                        <div className="flex items-center space-x-2 text-sm text-red-600">
                                            <Clock className="w-4 h-4" />
                                            <span>Berakhir: {formatDate(flashSale.end_date)}</span>
                                        </div>
                                    </div>
                                    
                                    <div className="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                        {flashSale.products.slice(0, 4).map((item) => (
                                            <div key={item.id} className="border border-gray-200 rounded-lg p-3">
                                                <h4 className="font-medium text-gray-900 text-sm mb-2 line-clamp-2">
                                                    {item.product.name}
                                                </h4>
                                                <div className="space-y-1">
                                                    <div className="flex items-center space-x-2">
                                                        <span className="text-lg font-bold text-red-600">
                                                            {formatCurrency(item.flash_price)}
                                                        </span>
                                                        <span className="text-xs bg-red-100 text-red-600 px-2 py-1 rounded">
                                                            -{item.discount_percentage}%
                                                        </span>
                                                    </div>
                                                    <div className="text-sm text-gray-500 line-through">
                                                        {formatCurrency(item.original_price)}
                                                    </div>
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                )}

                {/* Categories */}
                <div className="bg-white rounded-xl p-6 border border-gray-200">
                    <h2 className="text-2xl font-bold text-gray-900 mb-6">📂 Kategori Produk</h2>
                    <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
                        {categories.map((category) => (
                            <div key={category.id} className="border border-gray-200 rounded-lg p-4 hover:border-green-300 hover:shadow-sm transition-all cursor-pointer group">
                                <div className="text-center">
                                    <div className="w-12 h-12 bg-gradient-to-r from-green-100 to-emerald-100 rounded-lg flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform">
                                        <Tag className="text-green-600 w-6 h-6" />
                                    </div>
                                    <h3 className="font-medium text-gray-900 mb-1">{category.name}</h3>
                                    <p className="text-sm text-gray-500">
                                        {category.children?.length || 0} subkategori
                                    </p>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>

                {/* Featured Products */}
                <div className="bg-white rounded-xl p-6 border border-gray-200">
                    <div className="flex items-center justify-between mb-6">
                        <h2 className="text-2xl font-bold text-gray-900">🌟 Produk Unggulan</h2>
                        <Button className="bg-green-600 hover:bg-green-700">
                            Lihat Semua
                        </Button>
                    </div>
                    
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        {featuredProducts.map((product) => (
                            <div key={product.id} className="border border-gray-200 rounded-lg p-4 hover:shadow-lg transition-shadow group">
                                <div className="aspect-square bg-gray-100 rounded-lg mb-4 flex items-center justify-center">
                                    <ShoppingBag className="text-gray-400 w-12 h-12" />
                                </div>
                                
                                <h3 className="font-medium text-gray-900 mb-2 line-clamp-2 group-hover:text-green-600 transition-colors">
                                    {product.name}
                                </h3>
                                
                                <div className="space-y-1">
                                    <div className="flex items-center space-x-2">
                                        <span className="text-lg font-bold text-green-600">
                                            {formatCurrency(product.discount_price || product.price)}
                                        </span>
                                        {product.discount_price && (
                                            <span className="text-sm text-gray-500 line-through">
                                                {formatCurrency(product.price)}
                                            </span>
                                        )}
                                    </div>
                                    <div className="text-sm text-gray-500">
                                        📂 {product.category.name}
                                    </div>
                                    <div className="text-sm text-gray-500">
                                        🏪 {product.branch.name}
                                    </div>
                                </div>
                                
                                <Button className="w-full mt-4 bg-green-600 hover:bg-green-700">
                                    Lihat Detail
                                </Button>
                            </div>
                        ))}
                    </div>
                </div>

                {/* Branches Status */}
                <div className="bg-white rounded-xl p-6 border border-gray-200">
                    <h2 className="text-2xl font-bold text-gray-900 mb-6">🏪 Status Cabang</h2>
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                        {branches.map((branch) => (
                            <div key={branch.id} className="border border-gray-200 rounded-lg p-4">
                                <div className="flex items-center justify-between mb-2">
                                    <h3 className="font-medium text-gray-900">{branch.name}</h3>
                                    <span className={`px-2 py-1 rounded-full text-xs font-medium ${
                                        branch.status === 'open' 
                                            ? 'bg-green-100 text-green-600' 
                                            : 'bg-red-100 text-red-600'
                                    }`}>
                                        {branch.status === 'open' ? '🟢 Buka' : '🔴 Tutup'}
                                    </span>
                                </div>
                                <p className="text-sm text-gray-500">Kode: {branch.code}</p>
                            </div>
                        ))}
                    </div>
                </div>
            </div>
        </AppShell>
    );
}