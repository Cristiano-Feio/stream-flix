import React from "react";
import { HeroBanner } from "../components/HeroBanner";
import { ContentRow } from "../components/ContentRow";

const trendingNow = [
  { 
    id: 1, 
    title: "Shadow Realms", 
    description: "A young warrior must navigate a mystical world filled with danger and ancient secrets.",
    year: "2024",
    rating: "TV-MA",
    imageUrl: "https://images.unsplash.com/photo-1643677841226-d6427625f118?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxkcmFtYXRpYyUyMGZpbG0lMjBwb3N0ZXIlMjBkYXJrfGVufDF8fHx8MTc2MzgzNjYyM3ww&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 2, 
    title: "The Last Cinema", 
    description: "In a dying town, an old theater holds the key to unlocking memories of the past.",
    year: "2024",
    rating: "PG-13",
    imageUrl: "https://images.unsplash.com/photo-1739433437912-cca661ba902f?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxtb3ZpZSUyMHRoZWF0ZXIlMjBjaW5lbWF8ZW58MXx8fHwxNzYzODI2MDU4fDA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 3, 
    title: "Wild Horizons", 
    description: "An epic adventure following explorers as they traverse uncharted territories.",
    year: "2025",
    rating: "TV-14",
    imageUrl: "https://images.unsplash.com/photo-1743699537171-750edd44bd87?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxhZHZlbnR1cmUlMjBsYW5kc2NhcGUlMjBuYXR1cmV8ZW58MXx8fHwxNzYzODM2NjI0fDA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 4, 
    title: "Neon Nights", 
    description: "A gritty crime thriller set in the underbelly of a sprawling metropolis.",
    year: "2024",
    rating: "TV-MA",
    imageUrl: "https://images.unsplash.com/photo-1688549450664-8189b4ac4751?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx1cmJhbiUyMGNpdHklMjBuaWdodCUyMGxpZ2h0c3xlbnwxfHx8fDE3NjM4MzY2MjR8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 5, 
    title: "Quantum Dreams", 
    description: "Scientists discover a way to enter dreams, but the technology comes with a deadly price.",
    year: "2025",
    rating: "TV-14",
    imageUrl: "https://images.unsplash.com/photo-1720962158937-7ea890052166?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxzY2ktZmklMjBmdXR1cmlzdGljJTIwdGVjaG5vbG9neXxlbnwxfHx8fDE3NjM4MzY2MjR8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 6, 
    title: "Eternal Summer", 
    description: "A heartwarming romance about two souls who find each other against all odds.",
    year: "2024",
    rating: "PG-13",
    imageUrl: "https://images.unsplash.com/photo-1658851866325-49fb8b7fbcb2?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxyb21hbnRpYyUyMGNvdXBsZSUyMHN1bnNldHxlbnwxfHx8fDE3NjM3MzI2Mzl8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
];

const popularOnStreamflix = [
  { 
    id: 7, 
    title: "Whispers in the Dark", 
    description: "A paranormal investigator uncovers terrifying secrets in an abandoned mansion.",
    year: "2024",
    rating: "TV-MA",
    imageUrl: "https://images.unsplash.com/photo-1623426791029-a110a42416a0?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxob3Jyb3IlMjBkYXJrJTIwbXlzdGVyaW91c3xlbnwxfHx8fDE3NjM4MzY2MjV8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 8, 
    title: "Velocity", 
    description: "High-octane action as a former spy races against time to prevent a global catastrophe.",
    year: "2024",
    rating: "R",
    imageUrl: "https://images.unsplash.com/photo-1762417419967-d5ccd2ebe463?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjaW5lbWF0aWMlMjBtb3ZpZSUyMHNjZW5lJTIwYWN0aW9ufGVufDF8fHx8MTc2MzgzNjYyM3ww&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 9, 
    title: "The Prestige Hour", 
    description: "Behind the glamour of Hollywood lies a dark tale of ambition and betrayal.",
    year: "2025",
    rating: "TV-MA",
    imageUrl: "https://images.unsplash.com/photo-1643677841226-d6427625f118?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxkcmFtYXRpYyUyMGZpbG0lMjBwb3N0ZXIlMjBkYXJrfGVufDF8fHx8MTc2MzgzNjYyM3ww&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 10, 
    title: "Final Screening", 
    description: "A mysterious filmmaker's last work holds clues to his disappearance decades ago.",
    year: "2024",
    rating: "TV-14",
    imageUrl: "https://images.unsplash.com/photo-1739433437912-cca661ba902f?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxtb3ZpZSUyMHRoZWF0ZXIlMjBjaW5lbWF8ZW58MXx8fHwxNzYzODI2MDU4fDA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 11, 
    title: "Mountain Kings", 
    description: "A group of climbers must survive nature's fury and their own darkest fears.",
    year: "2024",
    rating: "PG-13",
    imageUrl: "https://images.unsplash.com/photo-1743699537171-750edd44bd87?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxhZHZlbnR1cmUlMjBsYW5kc2NhcGUlMjBuYXR1cmV8ZW58MXx8fHwxNzYzODM2NjI0fDA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 12, 
    title: "Cityscape", 
    description: "Interconnected stories reveal the hidden lives of residents in a bustling city.",
    year: "2025",
    rating: "TV-14",
    imageUrl: "https://images.unsplash.com/photo-1688549450664-8189b4ac4751?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx1cmJhbiUyMGNpdHklMjBuaWdodCUyMGxpZ2h0c3xlbnwxfHx8fDE3NjM4MzY2MjR8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
];

export function HomePage() {
  return (
    <>
      <HeroBanner />
      <div className="relative -mt-24 space-y-8 pb-8">
        <ContentRow title="Trending Now" items={trendingNow} />
        <ContentRow title="Popular on Streamflix" items={popularOnStreamflix} />
      </div>
    </>
  );
}