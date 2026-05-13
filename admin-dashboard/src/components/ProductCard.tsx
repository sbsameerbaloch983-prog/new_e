"use client";

import React, { useState } from 'react';
import { motion } from 'framer-motion';
import { 
  Edit2, 
  Trash2, 
  Eye, 
  MoreVertical,
  Star,
  CheckCircle2,
  Clock,
  Package
} from 'lucide-react';
import { cn, formatCurrency } from '@/lib/utils';

interface Product {
  id: string;
  name: string;
  price: number;
  category: string;
  image: string;
  stock: number;
  status: 'In Stock' | 'Low Stock' | 'Out of Stock';
  rating: number;
}

interface ProductCardProps {
  product: Product;
  onEdit?: (product: Product) => void;
  onDelete?: (id: string) => void;
}

export function ProductCard({ product, onEdit, onDelete }: ProductCardProps) {
  const [isHovered, setIsHovered] = useState(false);

  return (
    <motion.div
      layout
      onMouseEnter={() => setIsHovered(true)}
      onMouseLeave={() => setIsHovered(false)}
      className="glass-card rounded-3xl overflow-hidden group flex flex-col h-full"
    >
      <div className="relative aspect-square overflow-hidden">
        <img 
          src={product.image} 
          alt={product.name}
          className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
        />
        
        <div className="absolute top-4 left-4 flex gap-2">
          <span className={cn(
            "px-3 py-1 rounded-full text-xs font-bold backdrop-blur-md shadow-lg",
            product.status === 'In Stock' ? "bg-emerald-500/20 text-emerald-500 border border-emerald-500/30" :
            product.status === 'Low Stock' ? "bg-amber-500/20 text-amber-500 border border-amber-500/30" :
            "bg-rose-500/20 text-rose-500 border border-rose-500/30"
          )}>
            {product.status}
          </span>
        </div>

        <div className="absolute top-4 right-4">
          <button className="p-2 rounded-xl bg-background/50 backdrop-blur-md border border-white/10 text-white hover:bg-primary transition-colors">
            <MoreVertical size={16} />
          </button>
        </div>

        {/* Action Overlay */}
        <div className={cn(
          "absolute inset-0 bg-primary/20 backdrop-blur-sm flex items-center justify-center gap-4 transition-all duration-300",
          isHovered ? "opacity-100" : "opacity-0 pointer-events-none"
        )}>
          <button 
            onClick={() => onEdit?.(product)}
            className="p-3 rounded-2xl bg-white text-primary hover:bg-primary hover:text-white transition-all shadow-xl"
          >
            <Edit2 size={20} />
          </button>
          <button 
            onClick={() => onDelete?.(product.id)}
            className="p-3 rounded-2xl bg-white text-rose-500 hover:bg-rose-500 hover:text-white transition-all shadow-xl"
          >
            <Trash2 size={20} />
          </button>
        </div>
      </div>

      <div className="p-6 flex flex-col flex-1">
        <div className="flex justify-between items-start mb-2">
          <span className="text-xs font-bold text-primary uppercase tracking-wider font-inter">{product.category}</span>
          <div className="flex items-center gap-1 text-amber-500 text-xs font-bold">
            <Star size={12} fill="currentColor" />
            {product.rating}
          </div>
        </div>
        
        <h3 className="text-lg font-bold font-outfit mb-4 group-hover:text-primary transition-colors line-clamp-2">
          {product.name}
        </h3>
        
        <div className="mt-auto flex justify-between items-center">
          <span className="text-2xl font-bold font-outfit text-foreground">
            {formatCurrency(product.price)}
          </span>
          <div className="flex items-center gap-1 text-xs text-foreground/40 font-medium">
            <Package size={14} />
            {product.stock} left
          </div>
        </div>
      </div>
    </motion.div>
  );
}
