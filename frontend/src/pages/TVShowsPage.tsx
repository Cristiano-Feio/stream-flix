import {useEffect, useState} from "react"
import {ContentRow} from "../components/ContentRow";
import { getTitles, groupBygenre, CardItem } from "../api/titles";

export function TVShowsPage() {
  const [rows, setRows] = useState<{ genre: string; items: CardItem[] }[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);

  // Runs once when the page opens: ask the API for all films
  useEffect(() => {
    getTitles("SERIES")
      .then((titles) => setRows(groupBygenre(titles)))
      .catch((err) => setError(err.message))
      .finally(() => setLoading(false));
  }, []);

  return (
    <div className="pt-20 space-y-8 pb-8">
      <div className="px-4 md:px-12">
        <h1 className="text-white text-4xl mb-2">TV Shows</h1>
        <p className="text-white/70">Feature TV Shows for every mood</p>
      </div>
      {loading && <p className="px-4 md:px-12 text-white/70">Loading...</p>}
      {error && <p className="px-4 md:px-12 text-red-400">Could not load TV Shows: {error} </p>}

      {rows.map((row) => (
        <ContentRow key={row.genre} title={row.genre} items={row.items} />
      ))}
    </div>
  );
}
