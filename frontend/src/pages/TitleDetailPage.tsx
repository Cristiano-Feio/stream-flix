import  React, { useEffect, useState } from "react";
import { useParams } from "react-router-dom";
import { apiGet } from "../api/client";

type Title = {
  id: number;
  titleName: string;
  description?: string;
};

type ExternalRatings = {
  tmdbId: number;
  tmdbRating: number | null;
  tmdbVoteCount: number | null;
};

export function TitleDetailPage() {
  const { id } = useParams<{ id: string }>();
  const [title, setTitle] = useState<Title | null>(null);
  const [ratings, setRatings] = useState<ExternalRatings | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    if (!id) return;

    async function load() {
      try {
        setLoading(true);
        setError(null);

        const titleData = await apiGet(`/titles/${id}`);
        const ratingsData = await apiGet(`/titles/${id}/external-ratings`);

        setTitle(titleData);
        setRatings(ratingsData);
      } catch (e: any) {
        setError(e.message || "Failed to load title");
      } finally {
        setLoading(false);
      }
    }

    load();
  }, [id]);

  if (loading) {
    return <div className="text-white p-8">Loading...</div>;
  }

  if (error || !title) {
    return <div className="text-red-500 p-8">{error || "Title not found"}</div>;
  }

  return (
    <div className="text-white p-8">
      <h1 className="text-3xl font-bold mb-4">{title.titleName}</h1>
      {title.description && (
        <p className="text-gray-300 mb-4">{title.description}</p>
      )}

      {ratings && (
        <div className="mb-4">
          <p>TMDB ID: {ratings.tmdbId}</p>
          <p>
            TMDB Rating:{" "}
            {ratings.tmdbRating !== null
              ? `${ratings.tmdbRating} (${ratings.tmdbVoteCount} votes)`
              : "No rating available"}
          </p>
        </div>
      )}

      <button className="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded">
        Play
      </button>
    </div>
  );
}
