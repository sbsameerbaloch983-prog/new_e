"use client";

import React, { useState, useEffect } from 'react';
import { DashboardLayout } from '@/components/DashboardLayout';
import { ProductCard } from '@/components/ProductCard';
import { 
  Plus, 
  Search, 
  Filter, 
  LayoutGrid, 
  List,
  ChevronDown,
  Download,
  Loader2
} from 'lucide-react';
import { motion, AnimatePresence } from 'framer-motion';
import { api } from '@/lib/api-service';
import { cn } from '@/lib/utils';

export default function ProductsPage() {
  const [view, setView] = useState<'grid' | 'list'>('grid');
  const [searchQuery, setSearchQuery] = useState('');
  const [products, setProducts] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    loadProducts();
  }, []);

  const loadProducts = async () => {
    try {
      setLoading(true);
      const data = await api.products.getAll();
      setProducts(data);
    } catch (err: any) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  };

  const filteredProducts = products.filter(p => 
    p.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
    p.category?.name.toLowerCase().includes(searchQuery.toLowerCase())
  );

  return (
    <DashboardLayout>
      <div className="flex flex-col gap-8">
        <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
          <div>
            <h1 className="text-4xl font-bold font-outfit mb-2">Systems Catalog</h1>
            <p className="text-foreground/40 font-inter">Manage your neural systems, inventory and neural categories.</p>
          </div>
          
          <div className="flex gap-3 w-full md:w-auto">
            <button className="flex-1 md:flex-none flex items-center justify-center gap-2 px-6 py-3 rounded-2xl border border-border/50 hover:bg-card/50 transition-colors font-medium">
              <Download size={18} />
              Export
            </button>
            <button className="flex-1 md:flex-none flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-primary text-white hover:bg-primary-hover shadow-lg shadow-primary/30 transition-all font-medium">
              <Plus size={18} />
              New System
            </button>
          </div>
        </div>

        {/* Filters & Tools */}
        <div className="glass-card p-4 rounded-3xl flex flex-col md:flex-row justify-between gap-4">
          <div className="flex items-center flex-1 max-w-md relative group">
            <Search className="absolute left-4 text-foreground/40 group-focus-within:text-primary transition-colors" size={18} />
            <input 
              type="text" 
              placeholder="Search systems..."
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              className="w-full bg-background/50 border border-border/50 rounded-2xl py-2.5 pl-12 pr-4 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/50 transition-all text-sm font-inter"
            />
          </div>
          
          <div className="flex items-center gap-3">
            <button className="flex items-center gap-2 px-4 py-2.5 rounded-2xl border border-border/50 hover:bg-card/50 transition-colors text-sm font-medium">
              <Filter size={16} />
              Filters
              <ChevronDown size={14} />
            </button>
            
            <div className="h-8 w-[1px] bg-border/50 mx-1" />
            
            <div className="flex p-1 bg-background/50 border border-border/50 rounded-2xl">
              <button 
                onClick={() => setView('grid')}
                className={cn(
                  "p-2 rounded-xl transition-all",
                  view === 'grid' ? "bg-white dark:bg-card shadow-sm text-primary" : "text-foreground/40 hover:text-foreground"
                )}
              >
                <LayoutGrid size={18} />
              </button>
              <button 
                onClick={() => setView('list')}
                className={cn(
                  "p-2 rounded-xl transition-all",
                  view === 'list' ? "bg-white dark:bg-card shadow-sm text-primary" : "text-foreground/40 hover:text-foreground"
                )}
              >
                <List size={18} />
              </button>
            </div>
          </div>
        </div>

        {/* Products Grid */}
        {loading ? (
          <div className="flex flex-col items-center justify-center py-20 gap-4">
            <Loader2 className="w-12 h-12 text-primary animate-spin" />
            <p className="text-foreground/40 font-inter animate-pulse">Syncing with neural network...</p>
          </div>
        ) : error ? (
          <div className="glass-card p-12 text-center border-red-500/20">
            <p className="text-red-500 font-medium mb-4">{error}</p>
            <button onClick={loadProducts} className="text-primary hover:underline font-inter">Try Again</button>
          </div>
        ) : (
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            <AnimatePresence>
              {filteredProducts.map((product) => (
                <motion.div
                  key={product.id}
                  initial={{ opacity: 0, scale: 0.9 }}
                  animate={{ opacity: 1, scale: 1 }}
                  exit={{ opacity: 0, scale: 0.9 }}
                  transition={{ duration: 0.2 }}
                >
                  <ProductCard product={{
                    id: product.id,
                    name: product.name,
                    price: parseFloat(product.price),
                    category: product.category?.name || 'Uncategorized',
                    image: product.thumbnail.startsWith('http') ? product.thumbnail : `http://localhost:8000/${product.thumbnail}`,
                    stock: product.stock,
                    status: product.stock > 10 ? 'In Stock' : product.stock > 0 ? 'Low Stock' : 'Out of Stock',
                    rating: parseFloat(product.rating || '4.5')
                  }} />
                </motion.div>
              ))}
            </AnimatePresence>
            {filteredProducts.length === 0 && (
              <div className="col-span-full py-20 text-center glass-card">
                <p className="text-foreground/40 font-inter">No systems found matching your search.</p>
              </div>
            )}
          </div>
        )}
      </div>
    </DashboardLayout>
  );
}
