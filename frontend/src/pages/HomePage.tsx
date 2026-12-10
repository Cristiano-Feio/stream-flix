import {useEffect, useState} from "react";
import { HeroBanner } from "../components/HeroBanner";
import { ContentRow } from "../components/ContentRow";
import { getTitles, groupBygenre, CardItem} from "../api/titles";

export function HomePage () {
  const [rows, setRows] = useState<{ genre: string; items: CardItem[]} []> ([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);

  // runs once when the page opens, asks API for all the titles
  useEffect (() => {
    getTitles()
      .then((titles) => setRows(groupBygenre(titles)))
      .catch((err) => setError(err.message))
      .finally(() => setLoading(false));
  }, []);

  return (
   <div className="pb-8">
    <HeroBanner />
    <div className="space-y-8 -mt-32 relative z-10">
      {loading && <p className="px-4 md:px-12 text-white/70">Loading...</p>}
      {error && <p className="px-4 md:px-12 text-red-400">Could not load titles: {error}</p>}

      {rows.map((row) => ( <ContentRow key={row.genre} title={row.genre} items={row.items} />))}
    </div>
   </div>
  )
}

