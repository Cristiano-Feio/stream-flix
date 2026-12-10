import {apiGet} from "./client";

// what the api sends back for one title 
export interface ApiTitle {
    id: number;
    name: string;
    type: "FILM" | "SERIES";
    description: string;
    minAge: number;
    availableQuality: string[];
    genre: {id:number; name:string} | null;
}

// what a card in contentRow needs
export interface CardItem {
    id: number;
    title: string;
    description: string;
    imageUrl: string;
    rating?: string;
}

// ask the API for titles (all, only films, or only series)
export async function getTitles(type?: "FILM" | "SERIES"): Promise<ApiTitle[]> {
    const query = type ? `?type=${type}` : "";
    return apiGet(`/titles${query}`);
}

export function toCardItem(t: ApiTitle): CardItem {
    return {
        id: t.id,
        title: t.name,  // API says "name", card wants "title"
        description: t.description,
        imageUrl: "", // No pictures in the database yet
        rating: `${t.minAge}+`,
    };
}

// make one row per genre 
export function groupBygenre(title: ApiTitle[]) {
    const groups = new Map<string, CardItem[]>();
    for ( const t of title ) {
        const genre = t.genre?.name ?? "Other";
        if (!groups.has(genre)) groups.set(genre, []);
        groups.get(genre)!.push(toCardItem(t))
    }
    return Array.from(groups, ([genre, items]) => ({genre, items}));
}
