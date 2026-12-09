import React from "react";
import { Search, Bell, User, ChevronDown } from "lucide-react";
import { useState } from "react";

interface HeaderProps {
  currentPage: string;
  onNavigate: (page: string) => void;
  onSwitchProfile?: () => void;
  onLogout?: () => void;
}

export function Header({ currentPage, onNavigate, onSwitchProfile, onLogout }: HeaderProps) {
  const [showProfileMenu, setShowProfileMenu] = useState(false);

  const navItems = [
    { id: "home", label: "Home" },
    { id: "tv-shows", label: "TV Shows" },
    { id: "movies", label: "Movies" },
    { id: "new-popular", label: "New & Popular" },
    { id: "my-list", label: "My List" },
  ];

  return (
    <header className="fixed top-0 left-0 right-0 z-50 bg-gradient-to-b from-black to-transparent">
      <div className="flex items-center justify-between px-4 py-4 md:px-12">
        {/* Logo */}
        <div className="flex items-center gap-8">
          <button 
            onClick={() => onNavigate("home")}
            className="text-red-600 tracking-tighter cursor-pointer"
          >
            STREAMFLIX
          </button>
          
          {/* Navigation */}
          <nav className="hidden md:flex gap-5">
            {navItems.map((item) => (
              <button
                key={item.id}
                onClick={() => onNavigate(item.id)}
                className={`transition-colors ${
                  currentPage === item.id
                    ? "text-white"
                    : "text-white/70 hover:text-white"
                }`}
              >
                {item.label}
              </button>
            ))}
          </nav>
        </div>

        {/* Right side icons */}
        <div className="flex items-center gap-5">
          <button className="text-white hover:text-white/70 transition-colors">
            <Search className="w-5 h-5" />
          </button>
          <button className="text-white hover:text-white/70 transition-colors">
            <Bell className="w-5 h-5" />
          </button>
          
          {/* Profile Dropdown */}
          <div className="relative">
            <button 
              className="flex items-center gap-2 text-white hover:text-white/70 transition-colors"
              onClick={() => setShowProfileMenu(!showProfileMenu)}
            >
              <User className="w-6 h-6" />
              <ChevronDown className="w-4 h-4" />
            </button>

            {/* Dropdown Menu */}
            {showProfileMenu && (
              <div className="absolute right-0 top-full mt-4 w-48 bg-black/95 border border-gray-700 py-2">
                <button 
                  className="w-full px-4 py-2 text-left text-white hover:bg-white/10 transition-colors"
                  onClick={() => {
                    setShowProfileMenu(false);
                    // Account settings action
                  }}
                >
                  Account
                </button>
                <button 
                  className="w-full px-4 py-2 text-left text-white hover:bg-white/10 transition-colors"
                  onClick={() => {
                    setShowProfileMenu(false);
                    // Help center action
                  }}
                >
                  Help Center
                </button>
                <div className="border-t border-gray-700 my-2"></div>
                <button 
                  className="w-full px-4 py-2 text-left text-white hover:bg-white/10 transition-colors"
                  onClick={() => {
                    setShowProfileMenu(false);
                    onSwitchProfile?.();
                  }}
                >
                  Switch Profile
                </button>
                <button 
                  className="w-full px-4 py-2 text-left text-white hover:bg-white/10 transition-colors"
                  onClick={() => {
                    setShowProfileMenu(false);
                    onLogout?.();
                  }}
                >
                  Sign out
                </button>
              </div>
            )}
          </div>
        </div>
      </div>
    </header>
  );
}