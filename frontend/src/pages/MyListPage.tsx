import React from "react";
import { ContentRow } from "../components/ContentRow";

const myList = [
  { 
    id: 401, 
    title: "Beyond the Peaks", 
    description: "Breathtaking documentary following mountaineers on their quest to summit the world's highest peaks.",
    year: "2024",
    rating: "TV-PG",
    imageUrl: "https://images.unsplash.com/photo-1743699537171-750edd44bd87?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxhZHZlbnR1cmUlMjBsYW5kc2NhcGUlMjBuYXR1cmV8ZW58MXx8fHwxNzYzODM2NjI0fDA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 402, 
    title: "Urban Legends", 
    description: "Each episode explores a different metropolitan myth and the truth behind it.",
    year: "2024",
    rating: "TV-14",
    imageUrl: "https://images.unsplash.com/photo-1688549450664-8189b4ac4751?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx1cmJhbiUyMGNpdHklMjBuaWdodCUyMGxpZ2h0c3xlbnwxfHx8fDE3NjM4MzY2MjR8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 403, 
    title: "Digital Revolution", 
    description: "How artificial intelligence is reshaping our world and what it means for humanity.",
    year: "2024",
    rating: "TV-14",
    imageUrl: "https://images.unsplash.com/photo-1720962158937-7ea890052166?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxzY2ktZmklMjBmdXR1cmlzdGljJTIwdGVjaG5vbG9neXxlbnwxfHx8fDE3NjM4MzY2MjR8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 404, 
    title: "Second Chances", 
    description: "A touching story about love, loss, and finding hope in unexpected places.",
    year: "2024",
    rating: "PG-13",
    imageUrl: "https://images.unsplash.com/photo-1658851866325-49fb8b7fbcb2?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxyb21hbnRpYyUyMGNvdXBsZSUyMHN1bnNldHxlbnwxfHx8fDE3NjM3MzI2Mzl8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 405, 
    title: "Midnight Manor", 
    description: "A chilling series about a hotel where guests check in but never check out.",
    year: "2024",
    rating: "TV-MA",
    imageUrl: "https://images.unsplash.com/photo-1623426791029-a110a42416a0?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxob3Jyb3IlMjBkYXJrJTIwbXlzdGVyaW91c3xlbnwxfHx8fDE3NjM4MzY2MjV8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 406, 
    title: "Code Red", 
    description: "When a pandemic strikes, heroes emerge from the most unlikely places.",
    year: "2024",
    rating: "TV-MA",
    imageUrl: "https://images.unsplash.com/photo-1762417419967-d5ccd2ebe463?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjaW5lbWF0aWMlMjBtb3ZpZSUyMHNjZW5lJTIwYWN0aW9ufGVufDF8fHx8MTc2MzgzNjYyM3ww&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 407, 
    title: "Quantum Dreams", 
    description: "Scientists discover a way to enter dreams, but the technology comes with a deadly price.",
    year: "2025",
    rating: "TV-14",
    imageUrl: "https://images.unsplash.com/photo-1720962158937-7ea890052166?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxzY2ktZmklMjBmdXR1cmlzdGljJTIwdGVjaG5vbG9neXxlbnwxfHx8fDE3NjM4MzY2MjR8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 408, 
    title: "The Prestige Hour", 
    description: "Behind the glamour of Hollywood lies a dark tale of ambition and betrayal.",
    year: "2025",
    rating: "TV-MA",
    imageUrl: "https://images.unsplash.com/photo-1643677841226-d6427625f118?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxkcmFtYXRpYyUyMGZpbG0lMjBwb3N0ZXIlMjBkYXJrfGVufDF8fHx8MTc2MzgzNjYyM3ww&ixlib=rb-4.1.0&q=80&w=1080" 
  },
];

export function MyListPage() {
  return (
    <div className="pt-20 space-y-8 pb-8">
      <div className="px-4 md:px-12">
        <h1 className="text-white text-4xl mb-2">My List</h1>
        <p className="text-white/70">Your personalized collection of favorites</p>
      </div>
      <ContentRow title="Continue Watching" items={myList.slice(0, 6)} />
      <ContentRow title="Saved for Later" items={myList.slice(2, 8)} />
    </div>
  );
}
