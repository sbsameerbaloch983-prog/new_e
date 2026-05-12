"use client";

import React, { useState } from 'react';
import { DashboardLayout } from '@/components/DashboardLayout';
import { 
  Upload, 
  Search, 
  Grid, 
  List, 
  MoreVertical, 
  FileText, 
  Image as ImageIcon,
  Folder,
  Trash2,
  Download,
  Plus
} from 'lucide-react';
import { motion, AnimatePresence } from 'framer-motion';
import { cn } from '@/lib/utils';

const MOCK_FILES = [
  { id: '1', name: 'banner-winter.jpg', size: '2.4 MB', type: 'image', date: 'Oct 12, 2023', url: 'https://images.unsplash.com/photo-1511511450040-677116ff389e?w=800' },
  { id: '2', name: 'product-catalog-2024.pdf', size: '15.8 MB', type: 'file', date: 'Oct 15, 2023', url: '#' },
  { id: '3', name: 'logo-dark.svg', size: '12 KB', type: 'image', date: 'Oct 16, 2023', url: 'https://api.dicebear.com/7.x/initials/svg?seed=SL' },
  { id: '4', name: 'featured-sofa.png', size: '4.1 MB', type: 'image', date: 'Oct 18, 2023', url: 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=800' },
  { id: '5', name: 'spring-collection.zip', size: '142 MB', type: 'folder', date: 'Oct 20, 2023', url: '#' },
  { id: '6', name: 'hero-mobile.jpg', size: '1.2 MB', type: 'image', date: 'Oct 22, 2023', url: 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800' },
];

export default function MediaPage() {
  const [view, setView] = useState<'grid' | 'list'>('grid');

  return (
    <DashboardLayout>
      <div className="flex flex-col gap-8">
        <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
          <div>
            <h1 className="text-4xl font-bold font-outfit mb-2">Media Library</h1>
            <p className="text-foreground/40 font-inter">Manage your images, videos and documents.</p>
          </div>
          
          <div className="flex gap-3">
            <button className="flex items-center gap-2 px-6 py-3 rounded-2xl bg-primary text-white hover:bg-primary-hover shadow-lg shadow-primary/30 transition-all font-medium">
              <Upload size={18} />
              Upload Files
            </button>
          </div>
        </div>

        {/* Media Tools */}
        <div className="glass-card p-4 rounded-3xl flex flex-col md:flex-row justify-between gap-4">
          <div className="flex items-center flex-1 max-w-md relative group">
            <Search className="absolute left-4 text-foreground/40 group-focus-within:text-primary transition-colors" size={18} />
            <input 
              type="text" 
              placeholder="Search files..."
              className="w-full bg-background/50 border border-border/50 rounded-2xl py-2.5 pl-12 pr-4 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/50 transition-all text-sm font-inter"
            />
          </div>
          
          <div className="flex items-center gap-3">
            <div className="flex p-1 bg-background/50 border border-border/50 rounded-2xl">
              <button 
                onClick={() => setView('grid')}
                className={cn("p-2 rounded-xl", view === 'grid' ? "bg-white dark:bg-card shadow-sm text-primary" : "text-foreground/40")}
              >
                <Grid size={18} />
              </button>
              <button 
                onClick={() => setView('list')}
                className={cn("p-2 rounded-xl", view === 'list' ? "bg-white dark:bg-card shadow-sm text-primary" : "text-foreground/40")}
              >
                <List size={18} />
              </button>
            </div>
          </div>
        </div>

        {/* Files Grid */}
        <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6">
          {MOCK_FILES.map((file) => (
            <motion.div
              key={file.id}
              whileHover={{ y: -5 }}
              className="glass-card rounded-2xl overflow-hidden group cursor-pointer"
            >
              <div className="aspect-square relative bg-foreground/5 flex items-center justify-center">
                {file.type === 'image' ? (
                  <img src={file.url} alt={file.name} className="w-full h-full object-cover transition-transform group-hover:scale-110" />
                ) : file.type === 'folder' ? (
                  <Folder size={48} className="text-primary/40" />
                ) : (
                  <FileText size={48} className="text-foreground/20" />
                )}
                
                <div className="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-3">
                  <button className="p-2 rounded-lg bg-white/10 backdrop-blur-md text-white hover:bg-white/20">
                    <Download size={16} />
                  </button>
                  <button className="p-2 rounded-lg bg-rose-500/80 backdrop-blur-md text-white hover:bg-rose-500">
                    <Trash2 size={16} />
                  </button>
                </div>
              </div>
              <div className="p-3">
                <p className="text-xs font-bold truncate mb-1">{file.name}</p>
                <div className="flex justify-between items-center text-[10px] text-foreground/40 uppercase font-bold">
                  <span>{file.size}</span>
                  <span>{file.date}</span>
                </div>
              </div>
            </motion.div>
          ))}
          
          {/* Add New Placeholder */}
          <div className="border-2 border-dashed border-border/50 rounded-2xl aspect-square flex flex-col items-center justify-center gap-2 text-foreground/20 hover:text-primary hover:border-primary/50 transition-all cursor-pointer">
            <Plus size={32} />
            <span className="text-xs font-bold">New Item</span>
          </div>
        </div>
      </div>
    </DashboardLayout>
  );
}
