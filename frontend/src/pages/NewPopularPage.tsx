import React from "react";
import { ContentRow } from "../components/ContentRow";

const newReleases = [
  { 
    id: 301, 
    title: "Tech Titans", 
    description: "A docuseries exploring the rise of technology giants and their impact on society.",
    year: "2025",
    rating: "TV-14",
    imageUrl: "https://images.unsplash.com/photo-1720962158937-7ea890052166?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxzY2ktZmklMjBmdXR1cmlzdGljJTIwdGVjaG5vbG9neXxlbnwxfHx8fDE3NjM4MzY2MjR8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 302, 
    title: "Love in Paris", 
    description: "An American artist falls for a French musician in the city of lights.",
    year: "2025",
    rating: "PG-13",
    imageUrl: "https://images.unsplash.com/photo-1658851866325-49fb8b7fbcb2?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxyb21hbnRpYyUyMGNvdXBsZSUyMHN1bnNldHxlbnwxfHx8fDE3NjM3MzI2Mzl8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 303, 
    title: "The Haunting", 
    description: "A family moves into a new home, only to discover it has a sinister past.",
    year: "2025",
    rating: "TV-MA",
    imageUrl: "https://images.unsplash.com/photo-1623426791029-a110a42416a0?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxob3Jyb3IlMjBkYXJrJTIwbXlzdGVyaW91c3xlbnwxfHx8fDE3NjM4MzY2MjV8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 304, 
    title: "Rising Storm", 
    description: "Elite soldiers embark on a dangerous mission behind enemy lines.",
    year: "2025",
    rating: "R",
    imageUrl: "https://images.unsplash.com/photo-1762417419967-d5ccd2ebe463?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjaW5lbWF0aWMlMjBtb3ZpZSUyMHNjZW5lJTIwYWN0aW9ufGVufDF8fHx8MTc2MzgzNjYyM3ww&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 305, 
    title: "Silk Road", 
    description: "A historical drama chronicling the ancient trade route that connected civilizations.",
    year: "2025",
    rating: "TV-14",
    imageUrl: "https://images.unsplash.com/photo-1643677841226-d6427625f118?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxkcmFtYXRpYyUyMGZpbG0lMjBwb3N0ZXIlMjBkYXJrfGVufDF8fHx8MTc2MzgzNjYyM3ww&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 306, 
    title: "Silver Screen Stories", 
    description: "Explore the golden age of cinema through rare footage and interviews.",
    year: "2025",
    rating: "TV-PG",
    imageUrl: "https://images.unsplash.com/photo-1739433437912-cca661ba902f?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxtb3ZpZSUyMHRoZWF0ZXIlMjBjaW5lbWF8ZW58MXx8fHwxNzYzODI2MDU4fDA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
];

const comingSoon = [
  { 
    id: 307, 
    title: "Quantum Dreams", 
    description: "Scientists discover a way to enter dreams, but the technology comes with a deadly price.",
    year: "2025",
    rating: "TV-14",
    imageUrl: "https://images.unsplash.com/photo-1720962158937-7ea890052166?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxzY2ktZmklMjBmdXR1cmlzdGljJTIwdGVjaG5vbG9neXxlbnwxfHx8fDE3NjM4MzY2MjR8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 308, 
    title: "Wild Horizons", 
    description: "An epic adventure following explorers as they traverse uncharted territories.",
    year: "2025",
    rating: "TV-14",
    imageUrl: "https://images.unsplash.com/photo-1743699537171-750edd44bd87?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxhZHZlbnR1cmUlMjBsYW5kc2NhcGUlMjBuYXR1cmV8ZW58MXx8fHwxNzYzODM2NjI0fDA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 309, 
    title: "Cityscape", 
    description: "Interconnected stories reveal the hidden lives of residents in a bustling city.",
    year: "2025",
    rating: "TV-14",
    imageUrl: "https://images.unsplash.com/photo-1688549450664-8189b4ac4751?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx1cmJhbiUyMGNpdHklMjBuaWdodCUyMGxpZ2h0c3xlbnwxfHx8fDE3NjM4MzY2MjR8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 310, 
    title: "The Prestige Hour", 
    description: "Behind the glamour of Hollywood lies a dark tale of ambition and betrayal.",
    year: "2025",
    rating: "TV-MA",
    imageUrl: "https://images.unsplash.com/photo-1643677841226-d6427625f118?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxkcmFtYXRpYyUyMGZpbG0lMjBwb3N0ZXIlMjBkYXJrfGVufDF8fHx8MTc2MzgzNjYyM3ww&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 311, 
    title: "Eternal Summer", 
    description: "A heartwarming romance about two souls who find each other against all odds.",
    year: "2025",
    rating: "PG-13",
    imageUrl: "https://images.unsplash.com/photo-1658851866325-49fb8b7fbcb2?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxyb21hbnRpYyUyMGNvdXBsZSUyMHN1bnNldHxlbnwxfHx8fDE3NjM3MzI2Mzl8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 312, 
    title: "Shadow Realms", 
    description: "A young warrior must navigate a mystical world filled with danger and ancient secrets.",
    year: "2025",
    rating: "TV-MA",
    imageUrl: "https://images.unsplash.com/photo-1643677841226-d6427625f118?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxkcmFtYXRpYyUyMGZpbG0lMjBwb3N0ZXIlMjBkYXJrfGVufDF8fHx8MTc2MzgzNjYyM3ww&ixlib=rb-4.1.0&q=80&w=1080" 
  },
];

const everyoneWatching = [
  { 
    id: 313, 
    title: "Velocity", 
    description: "High-octane action as a former spy races against time to prevent a global catastrophe.",
    year: "2024",
    rating: "R",
    imageUrl: "https://images.unsplash.com/photo-1762417419967-d5ccd2ebe463?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjaW5lbWF0aWMlMjBtb3ZpZSUyMHNjZW5lJTIwYWN0aW9ufGVufDF8fHx8MTc2MzgzNjYyM3ww&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 314, 
    title: "Whispers in the Dark", 
    description: "A paranormal investigator uncovers terrifying secrets in an abandoned mansion.",
    year: "2024",
    rating: "TV-MA",
    imageUrl: "https://images.unsplash.com/photo-1623426791029-a110a42416a0?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxob3Jyb3IlMjBkYXJrJTIwbXlzdGVyaW91c3xlbnwxfHx8fDE3NjM4MzY2MjV8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 315, 
    title: "Neon Nights", 
    description: "A gritty crime thriller set in the underbelly of a sprawling metropolis.",
    year: "2024",
    rating: "TV-MA",
    imageUrl: "https://images.unsplash.com/photo-1688549450664-8189b4ac4751?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx1cmJhbiUyMGNpdHklMjBuaWdodCUyMGxpZ2h0c3xlbnwxfHx8fDE3NjM4MzY2MjR8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 316, 
    title: "The Last Cinema", 
    description: "In a dying town, an old theater holds the key to unlocking memories of the past.",
    year: "2024",
    rating: "PG-13",
    imageUrl: "https://images.unsplash.com/photo-1739433437912-cca661ba902f?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxtb3ZpZSUyMHRoZWF0ZXIlMjBjaW5lbWF8ZW58MXx8fHwxNzYzODI2MDU4fDA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 317, 
    title: "Beyond the Peaks", 
    description: "Breathtaking documentary following mountaineers on their quest to summit the world's highest peaks.",
    year: "2024",
    rating: "TV-PG",
    imageUrl: "https://images.unsplash.com/photo-1743699537171-750edd44bd87?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxhZHZlbnR1cmUlMjBsYW5kc2NhcGUlMjBuYXR1cmV8ZW58MXx8fHwxNzYzODM2NjI0fDA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 318, 
    title: "Digital Revolution", 
    description: "How artificial intelligence is reshaping our world and what it means for humanity.",
    year: "2024",
    rating: "TV-14",
    imageUrl: "https://images.unsplash.com/photo-1720962158937-7ea890052166?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxzY2ktZmklMjBmdXR1cmlzdGljJTIwdGVjaG5vbG9neXxlbnwxfHx8fDE3NjM4MzY2MjR8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
];

export function NewPopularPage() {
  return (
    <div className="pt-20 space-y-8 pb-8">
      <div className="px-4 md:px-12">
        <h1 className="text-white text-4xl mb-2">New & Popular</h1>
        <p className="text-white/70">Fresh releases and trending content</p>
      </div>
      <ContentRow title="New on Streamflix" items={newReleases} />
      <ContentRow title="Coming Soon" items={comingSoon} />
      <ContentRow title="Everyone's Watching" items={everyoneWatching} />
    </div>
  );
}
