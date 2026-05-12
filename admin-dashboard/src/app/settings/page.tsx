"use client";

import React, { useState } from 'react';
import { DashboardLayout } from '@/components/DashboardLayout';
import { 
  Settings as SettingsIcon, 
  Palette, 
  Globe, 
  Bell, 
  Shield, 
  Save,
  Type,
  Layout,
  Image as ImageIcon,
  Smartphone,
  ChevronRight
} from 'lucide-react';
import { cn } from '@/lib/utils';
import { motion, AnimatePresence } from 'framer-motion';

const TABS = [
  { id: 'general', label: 'General', icon: Globe },
  { id: 'appearance', label: 'Appearance', icon: Palette },
  { id: 'content', label: 'Content Control', icon: Type },
  { id: 'layout', label: 'Homepage Layout', icon: Layout },
  { id: 'notifications', label: 'Notifications', icon: Bell },
  { id: 'security', label: 'Security', icon: Shield },
];

export default function SettingsPage() {
  const [activeTab, setActiveTab] = useState('appearance');
  const [isSaving, setIsSaving] = useState(false);

  const handleSave = () => {
    setIsSaving(true);
    setTimeout(() => setIsSaving(false), 1500);
  };

  return (
    <DashboardLayout>
      <div className="flex flex-col gap-8">
        <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
          <div>
            <h1 className="text-4xl font-bold font-outfit mb-2">System Settings</h1>
            <p className="text-foreground/40 font-inter">Customize your dashboard and website configuration.</p>
          </div>
          
          <button 
            onClick={handleSave}
            disabled={isSaving}
            className="flex items-center justify-center gap-2 px-8 py-3 rounded-2xl bg-primary text-white hover:bg-primary-hover shadow-lg shadow-primary/30 transition-all font-medium disabled:opacity-70"
          >
            {isSaving ? (
              <motion.div
                animate={{ rotate: 360 }}
                transition={{ repeat: Infinity, duration: 1, ease: 'linear' }}
              >
                <SettingsIcon size={18} />
              </motion.div>
            ) : <Save size={18} />}
            {isSaving ? 'Saving Changes...' : 'Save Settings'}
          </button>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-4 gap-8">
          {/* Settings Sidebar */}
          <div className="lg:col-span-1 space-y-2">
            {TABS.map((tab) => (
              <button
                key={tab.id}
                onClick={() => setActiveTab(tab.id)}
                className={cn(
                  "w-full flex items-center justify-between px-6 py-4 rounded-2xl transition-all group",
                  activeTab === tab.id 
                    ? "bg-primary text-white shadow-lg shadow-primary/20" 
                    : "hover:bg-card/50 text-foreground/60 hover:text-foreground border border-transparent hover:border-border/50"
                )}
              >
                <div className="flex items-center gap-4">
                  <tab.icon size={20} className={cn(
                    "transition-transform group-hover:scale-110",
                    activeTab === tab.id ? "text-white" : "text-foreground/40 group-hover:text-primary"
                  )} />
                  <span className="font-bold font-outfit">{tab.label}</span>
                </div>
                {activeTab === tab.id && <ChevronRight size={16} />}
              </button>
            ))}
          </div>

          {/* Settings Content */}
          <div className="lg:col-span-3">
            <AnimatePresence mode="wait">
              <motion.div
                key={activeTab}
                initial={{ opacity: 0, x: 20 }}
                animate={{ opacity: 1, x: 0 }}
                exit={{ opacity: 0, x: -20 }}
                className="glass-card rounded-[2.5rem] p-10 space-y-10"
              >
                {activeTab === 'appearance' && (
                  <>
                    <section>
                      <h3 className="text-xl font-bold font-outfit mb-6 flex items-center gap-3">
                        <Palette className="text-primary" /> Theme Customization
                      </h3>
                      <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div className="space-y-3">
                          <label className="text-sm font-bold text-foreground/60 ml-1">Primary Color</label>
                          <div className="flex gap-4">
                            {['#6366f1', '#a855f7', '#f43f5e', '#10b981', '#f59e0b'].map((color) => (
                              <button 
                                key={color}
                                className="w-10 h-10 rounded-xl border-2 border-white/10 hover:scale-110 transition-transform shadow-lg"
                                style={{ backgroundColor: color }}
                              />
                            ))}
                          </div>
                        </div>
                        <div className="space-y-3">
                          <label className="text-sm font-bold text-foreground/60 ml-1">Accent Style</label>
                          <select className="w-full bg-background/50 border border-border/50 rounded-2xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-primary/20">
                            <option>Glassmorphism (Modern)</option>
                            <option>Solid Minimal (Clean)</option>
                            <option>Neumorphism (Soft)</option>
                          </select>
                        </div>
                      </div>
                    </section>

                    <section>
                      <h3 className="text-xl font-bold font-outfit mb-6 flex items-center gap-3">
                        <ImageIcon className="text-primary" /> Branding
                      </h3>
                      <div className="flex items-center gap-8 p-6 bg-foreground/5 rounded-3xl border border-border/50">
                        <div className="w-24 h-24 rounded-2xl bg-white flex items-center justify-center text-primary font-bold text-4xl shadow-inner overflow-hidden">
                          <img src="https://api.dicebear.com/7.x/initials/svg?seed=SL&backgroundColor=6366f1" alt="Logo" />
                        </div>
                        <div className="flex-1 space-y-4">
                          <p className="text-sm text-foreground/60">Upload your logo. Recommended size 512x512px.</p>
                          <div className="flex gap-4">
                            <button className="px-6 py-2 rounded-xl bg-primary text-white text-sm font-bold">Change Logo</button>
                            <button className="px-6 py-2 rounded-xl border border-border/50 text-sm font-bold">Remove</button>
                          </div>
                        </div>
                      </div>
                    </section>
                  </>
                )}

                {activeTab === 'content' && (
                  <>
                    <section>
                      <h3 className="text-xl font-bold font-outfit mb-6 flex items-center gap-3">
                        <Type className="text-primary" /> Dynamic Content Control
                      </h3>
                      <div className="space-y-6">
                        <div className="space-y-3">
                          <label className="text-sm font-bold text-foreground/60 ml-1">Website Title</label>
                          <input 
                            type="text" 
                            defaultValue="Starluxe Premium E-commerce"
                            className="w-full bg-background/50 border border-border/50 rounded-2xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-primary/20"
                          />
                        </div>
                        <div className="space-y-3">
                          <label className="text-sm font-bold text-foreground/60 ml-1">Hero Section Headline</label>
                          <textarea 
                            defaultValue="Experience the Future of Luxury Shopping with Starluxe."
                            rows={3}
                            className="w-full bg-background/50 border border-border/50 rounded-2xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-primary/20"
                          />
                        </div>
                      </div>
                    </section>
                    
                    <section>
                      <h3 className="text-xl font-bold font-outfit mb-6 flex items-center gap-3">
                        <Layout className="text-primary" /> Homepage Sections
                      </h3>
                      <div className="space-y-4">
                        {['Hero Banner', 'Featured Products', 'Newsletter', 'Testimonials', 'Flash Sales'].map((section) => (
                          <div key={section} className="flex items-center justify-between p-4 bg-background/50 border border-border/50 rounded-2xl">
                            <span className="font-bold font-outfit">{section}</span>
                            <div className="flex items-center gap-4">
                              <button className="text-xs text-primary font-bold">Edit Content</button>
                              <div className="w-12 h-6 bg-primary rounded-full relative cursor-pointer">
                                <div className="absolute right-1 top-1 w-4 h-4 bg-white rounded-full shadow-sm" />
                              </div>
                            </div>
                          </div>
                        ))}
                      </div>
                    </section>
                  </>
                )}
              </motion.div>
            </AnimatePresence>
          </div>
        </div>
      </div>
    </DashboardLayout>
  );
}
