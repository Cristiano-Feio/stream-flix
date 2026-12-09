import React from "react";

interface Profile {
  id: string;
  name: string;
  avatar: string;
}

interface ProfileSelectionProps {
  onSelectProfile: (profileId: string) => void;
}

const profiles: Profile[] = [
  { id: "1", name: "Alex", avatar: "https://i.pravatar.cc/150?img=33" },
  { id: "2", name: "Sam", avatar: "https://i.pravatar.cc/150?img=44" },
  { id: "3", name: "Jordan", avatar: "https://i.pravatar.cc/150?img=22" },
  { id: "4", name: "Casey", avatar: "https://i.pravatar.cc/150?img=11" },
  { id: "5", name: "Kids", avatar: "https://i.pravatar.cc/150?img=65" },
];

export function ProfileSelection({ onSelectProfile }: ProfileSelectionProps) {
  return (
    <div className="min-h-screen bg-black flex flex-col items-center justify-center px-4">
      {/* Logo */}
      <div className="absolute top-8 left-8">
        <h1 className="text-red-600 font-bold text-3xl">STREAMFLIX</h1>
      </div>

      {/* Profile Selection Content */}
      <div className="flex flex-col items-center max-w-5xl w-full">
        <h2 className="text-white text-5xl mb-12">Who's watching?</h2>

        {/* Profile Grid */}
        <div className="flex flex-wrap justify-center gap-6 mb-16">
          {profiles.map((profile) => (
            <button
              key={profile.id}
              onClick={() => onSelectProfile(profile.id)}
              className="flex flex-col items-center group cursor-pointer"
            >
              <div className="relative w-36 h-36 mb-3 overflow-hidden rounded border-4 border-transparent group-hover:border-white transition-all duration-200">
                <img
                  src={profile.avatar}
                  alt={profile.name}
                  className="w-full h-full object-cover"
                />
                {/* Hover Overlay */}
                <div className="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition-all duration-200" />
              </div>
              <span className="text-gray-400 group-hover:text-white transition-colors duration-200 text-lg">
                {profile.name}
              </span>
            </button>
          ))}

          {/* Add Profile Button */}
          <button className="flex flex-col items-center group cursor-pointer">
            <div className="w-36 h-36 mb-3 flex items-center justify-center bg-gray-800 group-hover:bg-gray-700 rounded transition-colors duration-200">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                className="w-20 h-20 text-gray-600 group-hover:text-gray-500"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
              >
                <path
                  strokeLinecap="round"
                  strokeLinejoin="round"
                  strokeWidth={1.5}
                  d="M12 4v16m8-8H4"
                />
              </svg>
            </div>
            <span className="text-gray-400 group-hover:text-white transition-colors duration-200 text-lg">
              Add Profile
            </span>
          </button>
        </div>

        {/* Manage Profiles Button */}
        <button className="px-6 py-3 border-2 border-gray-500 text-gray-400 hover:border-white hover:text-white transition-all duration-200 tracking-widest uppercase text-sm">
          Manage Profiles
        </button>
      </div>
    </div>
  );
}
