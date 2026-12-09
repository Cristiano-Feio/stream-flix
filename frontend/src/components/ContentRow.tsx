import React from "react";
import { ChevronLeft, ChevronRight, Play, Plus, ThumbsUp } from "lucide-react";
import { useRef, useState } from "react";
import { ImageWithFallback } from "./figma/ImageWithFallback";

interface ContentItem {
  id: number;
  title: string;
  description: string;
  imageUrl: string;
  year?: string;
  rating?: string;
}

interface ContentRowProps {
  title: string;
  items: ContentItem[];
}

export function ContentRow({ title, items }: ContentRowProps) {
  const scrollContainerRef = useRef<HTMLDivElement>(null);
  const [showLeftArrow, setShowLeftArrow] = useState(false);
  const [showRightArrow, setShowRightArrow] = useState(true);
  const [hoveredId, setHoveredId] = useState<number | null>(null);

  const scroll = (direction: "left" | "right") => {
    if (scrollContainerRef.current) {
      const scrollAmount = direction === "left" ? -800 : 800;
      scrollContainerRef.current.scrollBy({ left: scrollAmount, behavior: "smooth" });
    }
  };

  const handleScroll = () => {
    if (scrollContainerRef.current) {
      const { scrollLeft, scrollWidth, clientWidth } = scrollContainerRef.current;
      setShowLeftArrow(scrollLeft > 0);
      setShowRightArrow(scrollLeft < scrollWidth - clientWidth - 10);
    }
  };

  return (
    <div className="group relative px-4 md:px-12 mb-8">
      <h2 className="text-white mb-4">{title}</h2>
      
      {/* Left Arrow */}
      {showLeftArrow && (
        <button
          onClick={() => scroll("left")}
          className="absolute left-0 top-[50%] z-10 h-full w-12 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity"
        >
          <ChevronLeft className="w-8 h-8 text-white" />
        </button>
      )}

      {/* Scrollable Container */}
      <div
        ref={scrollContainerRef}
        onScroll={handleScroll}
        className="flex gap-2 overflow-x-scroll scrollbar-hide scroll-smooth"
        style={{ scrollbarWidth: "none", msOverflowStyle: "none" }}
      >
        {items.map((item) => (
          <div
            key={item.id}
            className="relative min-w-[200px] md:min-w-[280px] aspect-video cursor-pointer transition-all duration-300"
            onMouseEnter={() => setHoveredId(item.id)}
            onMouseLeave={() => setHoveredId(null)}
            style={{
              transform: hoveredId === item.id ? "scale(1.3)" : "scale(1)",
              zIndex: hoveredId === item.id ? 20 : 1,
            }}
          >
            <ImageWithFallback
              src={item.imageUrl}
              alt={item.title}
              className="w-full h-full object-cover rounded"
            />
            
            {/* Hover Overlay */}
            {hoveredId === item.id && (
              <div className="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-transparent rounded flex flex-col justify-end p-4 animate-in fade-in duration-200">
                <h3 className="text-white mb-2">{item.title}</h3>
                <p className="text-white/80 text-sm mb-3 line-clamp-2">{item.description}</p>
                
                <div className="flex items-center gap-2 mb-2">
                  {item.year && <span className="text-white/70 text-sm">{item.year}</span>}
                  {item.rating && <span className="text-white/70 text-sm border border-white/40 px-1">{item.rating}</span>}
                </div>
                
                <div className="flex gap-2">
                  <button className="bg-white text-black rounded-full p-2 hover:bg-white/80 transition-colors">
                    <Play className="w-4 h-4 fill-black" />
                  </button>
                  <button className="bg-transparent border-2 border-white/50 text-white rounded-full p-2 hover:border-white transition-colors">
                    <Plus className="w-4 h-4" />
                  </button>
                  <button className="bg-transparent border-2 border-white/50 text-white rounded-full p-2 hover:border-white transition-colors">
                    <ThumbsUp className="w-4 h-4" />
                  </button>
                </div>
              </div>
            )}
          </div>
        ))}
      </div>

      {/* Right Arrow */}
      {showRightArrow && (
        <button
          onClick={() => scroll("right")}
          className="absolute right-0 top-[50%] z-10 h-full w-12 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity"
        >
          <ChevronRight className="w-8 h-8 text-white" />
        </button>
      )}
    </div>
  );
}
