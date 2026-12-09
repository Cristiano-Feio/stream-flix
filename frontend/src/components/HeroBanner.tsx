import React from "react";
import { Play, Info } from "lucide-react";
import { Button } from "./ui/button";
import { ImageWithFallback } from "./figma/ImageWithFallback";

export function HeroBanner() {
  return (
    <div className="relative h-[80vh] w-full">
      {/* Background Image */}
      <div className="absolute inset-0">
        <ImageWithFallback
          src="https://images.unsplash.com/photo-1762417419967-d5ccd2ebe463?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjaW5lbWF0aWMlMjBtb3ZpZSUyMHNjZW5lJTIwYWN0aW9ufGVufDF8fHx8MTc2MzgzNjYyM3ww&ixlib=rb-4.1.0&q=80&w=1080"
          alt="Featured content"
          className="w-full h-full object-cover"
        />
        {/* Gradient overlays */}
        <div className="absolute inset-0 bg-gradient-to-r from-black via-black/50 to-transparent" />
        <div className="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-black to-transparent" />
      </div>

      {/* Content */}
      <div className="relative h-full flex flex-col justify-center px-4 md:px-12 max-w-2xl">
        <div className="space-y-4">
          <h1 className="text-white text-5xl md:text-7xl">
            The Dark Chronicles
          </h1>
          <p className="text-white/90 text-lg max-w-lg">
            A gripping tale of mystery and adventure that will keep you on the edge of your seat. 
            Follow the journey of unlikely heroes as they navigate a world of danger and intrigue.
          </p>
          
          <div className="flex gap-3 pt-2">
            <Button size="lg" className="bg-white text-black hover:bg-white/80 gap-2">
              <Play className="w-5 h-5 fill-black" />
              Play
            </Button>
            <Button 
              size="lg" 
              variant="secondary" 
              className="bg-gray-500/70 text-white hover:bg-gray-500/50 gap-2"
            >
              <Info className="w-5 h-5" />
              More Info
            </Button>
          </div>
        </div>
      </div>
    </div>
  );
}
