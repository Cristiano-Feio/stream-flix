import React from "react";
import { ContentRow } from "../components/ContentRow";

const actionMovies = [
  { 
    id: 201, 
    title: "Velocity", 
    description: "High-octane action as a former spy races against time to prevent a global catastrophe.",
    year: "2024",
    rating: "R",
    imageUrl: "https://images.unsplash.com/photo-1762417419967-d5ccd2ebe463?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjaW5lbWF0aWMlMjBtb3ZpZSUyMHNjZW5lJTIwYWN0aW9ufGVufDF8fHx8MTc2MzgzNjYyM3ww&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 202, 
    title: "Rising Storm", 
    description: "Elite soldiers embark on a dangerous mission behind enemy lines.",
    year: "2025",
    rating: "R",
    imageUrl: "https://images.unsplash.com/photo-1762417419967-d5ccd2ebe463?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjaW5lbWF0aWMlMjBtb3ZpZSUyMHNjZW5lJTIwYWN0aW9ufGVufDF8fHx8MTc2MzgzNjYyM3ww&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 203, 
    title: "Code Red", 
    description: "When a pandemic strikes, heroes emerge from the most unlikely places.",
    year: "2024",
    rating: "R",
    imageUrl: "https://images.unsplash.com/photo-1762417419967-d5ccd2ebe463?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjaW5lbWF0aWMlMjBtb3ZpZSUyMHNjZW5lJTIwYWN0aW9ufGVufDF8fHx8MTc2MzgzNjYyM3ww&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 204, 
    title: "Shadow Realms", 
    description: "A young warrior must navigate a mystical world filled with danger and ancient secrets.",
    year: "2024",
    rating: "PG-13",
    imageUrl: "https://images.unsplash.com/photo-1643677841226-d6427625f118?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxkcmFtYXRpYyUyMGZpbG0lMjBwb3N0ZXIlMjBkYXJrfGVufDF8fHx8MTc2MzgzNjYyM3ww&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 205, 
    title: "Neon Nights", 
    description: "A gritty crime thriller set in the underbelly of a sprawling metropolis.",
    year: "2024",
    rating: "R",
    imageUrl: "https://images.unsplash.com/photo-1688549450664-8189b4ac4751?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx1cmJhbiUyMGNpdHklMjBuaWdodCUyMGxpZ2h0c3xlbnwxfHx8fDE3NjM4MzY2MjR8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 206, 
    title: "Wild Horizons", 
    description: "An epic adventure following explorers as they traverse uncharted territories.",
    year: "2025",
    rating: "PG-13",
    imageUrl: "https://images.unsplash.com/photo-1743699537171-750edd44bd87?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxhZHZlbnR1cmUlMjBsYW5kc2NhcGUlMjBuYXR1cmV8ZW58MXx8fHwxNzYzODM2NjI0fDA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
];

const romanticMovies = [
  { 
    id: 207, 
    title: "Eternal Summer", 
    description: "A heartwarming romance about two souls who find each other against all odds.",
    year: "2024",
    rating: "PG-13",
    imageUrl: "https://images.unsplash.com/photo-1658851866325-49fb8b7fbcb2?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxyb21hbnRpYyUyMGNvdXBsZSUyMHN1bnNldHxlbnwxfHx8fDE3NjM3MzI2Mzl8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 208, 
    title: "Love in Paris", 
    description: "An American artist falls for a French musician in the city of lights.",
    year: "2025",
    rating: "PG-13",
    imageUrl: "https://images.unsplash.com/photo-1658851866325-49fb8b7fbcb2?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxyb21hbnRpYyUyMGNvdXBsZSUyMHN1bnNldHxlbnwxfHx8fDE3NjM3MzI2Mzl8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 209, 
    title: "Second Chances", 
    description: "A touching story about love, loss, and finding hope in unexpected places.",
    year: "2024",
    rating: "PG-13",
    imageUrl: "https://images.unsplash.com/photo-1658851866325-49fb8b7fbcb2?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxyb21hbnRpYyUyMGNvdXBsZSUyMHN1bnNldHxlbnwxfHx8fDE3NjM3MzI2Mzl8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 210, 
    title: "The Last Cinema", 
    description: "In a dying town, an old theater holds the key to unlocking memories of the past.",
    year: "2024",
    rating: "PG-13",
    imageUrl: "https://images.unsplash.com/photo-1739433437912-cca661ba902f?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxtb3ZpZSUyMHRoZWF0ZXIlMjBjaW5lbWF8ZW58MXx8fHwxNzYzODI2MDU4fDA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 211, 
    title: "Cityscape", 
    description: "Interconnected stories reveal the hidden lives of residents in a bustling city.",
    year: "2025",
    rating: "PG-13",
    imageUrl: "https://images.unsplash.com/photo-1688549450664-8189b4ac4751?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx1cmJhbiUyMGNpdHklMjBuaWdodCUyMGxpZ2h0c3xlbnwxfHx8fDE3NjM4MzY2MjR8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 212, 
    title: "Mountain Kings", 
    description: "A group of climbers must survive nature's fury and their own darkest fears.",
    year: "2024",
    rating: "PG-13",
    imageUrl: "https://images.unsplash.com/photo-1743699537171-750edd44bd87?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxhZHZlbnR1cmUlMjBsYW5kc2NhcGUlMjBuYXR1cmV8ZW58MXx8fHwxNzYzODM2NjI0fDA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
];

const sciFiMovies = [
  { 
    id: 213, 
    title: "Quantum Dreams", 
    description: "Scientists discover a way to enter dreams, but the technology comes with a deadly price.",
    year: "2025",
    rating: "PG-13",
    imageUrl: "https://images.unsplash.com/photo-1720962158937-7ea890052166?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxzY2ktZmklMjBmdXR1cmlzdGljJTIwdGVjaG5vbG9neXxlbnwxfHx8fDE3NjM4MzY2MjR8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 214, 
    title: "Digital Revolution", 
    description: "How artificial intelligence is reshaping our world and what it means for humanity.",
    year: "2024",
    rating: "PG-13",
    imageUrl: "https://images.unsplash.com/photo-1720962158937-7ea890052166?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxzY2ktZmklMjBmdXR1cmlzdGljJTIwdGVjaG5vbG9neXxlbnwxfHx8fDE3NjM4MzY2MjR8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 215, 
    title: "Tech Titans", 
    description: "A docuseries exploring the rise of technology giants and their impact on society.",
    year: "2025",
    rating: "PG-13",
    imageUrl: "https://images.unsplash.com/photo-1720962158937-7ea890052166?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxzY2ktZmklMjBmdXR1cmlzdGljJTIwdGVjaG5vbG9neXxlbnwxfHx8fDE3NjM4MzY2MjR8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 216, 
    title: "Shadow Realms", 
    description: "A young warrior must navigate a mystical world filled with danger and ancient secrets.",
    year: "2024",
    rating: "PG-13",
    imageUrl: "https://images.unsplash.com/photo-1643677841226-d6427625f118?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxkcmFtYXRpYyUyMGZpbG0lMjBwb3N0ZXIlMjBkYXJrfGVufDF8fHx8MTc2MzgzNjYyM3ww&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 217, 
    title: "Neon Nights", 
    description: "A gritty crime thriller set in the underbelly of a sprawling metropolis.",
    year: "2024",
    rating: "R",
    imageUrl: "https://images.unsplash.com/photo-1688549450664-8189b4ac4751?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx1cmJhbiUyMGNpdHklMjBuaWdodCUyMGxpZ2h0c3xlbnwxfHx8fDE3NjM4MzY2MjR8MA&ixlib=rb-4.1.0&q=80&w=1080" 
  },
  { 
    id: 218, 
    title: "Velocity", 
    description: "High-octane action as a former spy races against time to prevent a global catastrophe.",
    year: "2024",
    rating: "R",
    imageUrl: "https://images.unsplash.com/photo-1762417419967-d5ccd2ebe463?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjaW5lbWF0aWMlMjBtb3ZpZSUyMHNjZW5lJTIwYWN0aW9ufGVufDF8fHx8MTc2MzgzNjYyM3ww&ixlib=rb-4.1.0&q=80&w=1080" 
  },
];

export function MoviesPage() {
  return (
    <div className="pt-20 space-y-8 pb-8">
      <div className="px-4 md:px-12">
        <h1 className="text-white text-4xl mb-2">Movies</h1>
        <p className="text-white/70">Feature films for every mood</p>
      </div>
      <ContentRow title="Action & Adventure" items={actionMovies} />
      <ContentRow title="Romance" items={romanticMovies} />
      <ContentRow title="Sci-Fi & Fantasy" items={sciFiMovies} />
    </div>
  );
}
