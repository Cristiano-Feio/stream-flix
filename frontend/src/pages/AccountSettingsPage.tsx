import React, { useState, useEffect } from "react";
import { useNavigate } from "react-router-dom";
import { Button } from "../components/ui/button";
import { Input } from "../components/ui/input";
import { apiGet, apiPost } from "../api/client";

interface UserAccount {
  id: number;
  email: string;
  isVerified: boolean;
  isBlocked: boolean;
  profiles: Array<{
    id: number;
    name: string;
    ageCategory: string;
  }>;
}

interface Profile {
  id: number;
  name: string;
  ageCategory: string;
  imageUrl: string | null;
  hasPin: boolean;
}

export function AccountSettingsPage() {
  const navigate = useNavigate();
  const [user, setUser] = useState<UserAccount | null>(null);
  const [profiles, setProfiles] = useState<Profile[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [newProfileName, setNewProfileName] = useState("");
  const [newProfileAgeCategory, setNewProfileAgeCategory] = useState("ADULTS");
  const [showAddProfile, setShowAddProfile] = useState(false);

  useEffect(() => {
    loadAccountData();
  }, []);

  async function loadAccountData() {
    try {
      setLoading(true);
      setError(null);

      const userData = await apiGet("/me");
      setUser(userData);

      if (userData.id) {
        const profilesData = await apiGet(`/accounts/${userData.id}/profiles`);
        setProfiles(profilesData);
      }
    } catch (e: any) {
      setError(e.message || "Failed to load account data");
      if (e.message?.includes("401") || e.message?.includes("403")) {
        navigate("/login");
      }
    } finally {
      setLoading(false);
    }
  }

  async function handleAddProfile() {
    if (!newProfileName.trim() || !user) return;

    try {
      const newProfile = await apiPost(`/accounts/${user.id}/profiles`, {
        profileName: newProfileName,
        ageCategory: newProfileAgeCategory,
      });

      setProfiles([...profiles, newProfile]);
      setNewProfileName("");
      setShowAddProfile(false);
      await loadAccountData();
    } catch (e: any) {
      setError(e.message || "Failed to create profile");
    }
  }

  async function handleDeleteProfile(profileId: number) {
    if (!confirm("Are you sure you want to delete this profile?")) return;
    if (profiles.length <= 1) {
      alert("Cannot delete the last profile");
      return;
    }

    try {
      // using fetch directly since we don't have apiDelete yet
      const response = await fetch(`http://localhost:8081/api/profiles/${profileId}`, {
        method: "DELETE",
        headers: {
          "Content-Type": "application/json",
          Authorization: `Bearer ${localStorage.getItem("authToken")}`,
        },
      });

      if (!response.ok) {
        throw new Error(`Failed to delete profile: ${response.status}`);
      }

      setProfiles(profiles.filter((p) => p.id !== profileId));
      await loadAccountData();
    } catch (e: any) {
      setError(e.message || "Failed to delete profile");
    }
  }

  if (loading) {
    return (
      <div className="min-h-screen bg-black text-white flex items-center justify-center">
        <div>Loading account settings...</div>
      </div>
    );
  }

  if (error && !user) {
    return (
      <div className="min-h-screen bg-black text-white flex items-center justify-center">
        <div className="text-red-500">{error}</div>
      </div>
    );
  }

  return (
    <div className="min-h-screen bg-black text-white p-8">
      <div className="max-w-4xl mx-auto">
        <h1 className="text-4xl font-bold mb-8">Account Settings</h1>

        {/* Account Information Section */}
        <section className="mb-8 p-6 bg-gray-900 rounded-lg">
          <h2 className="text-2xl font-semibold mb-4">Account Information</h2>
          {user && (
            <div className="space-y-2">
              <div>
                <span className="text-gray-400">Email:</span>{" "}
                <span className="text-white">{user.email}</span>
              </div>
              <div>
                <span className="text-gray-400">Status:</span>{" "}
                <span
                  className={
                    user.isVerified
                      ? "text-green-500"
                      : "text-yellow-500"
                  }
                >
                  {user.isVerified ? "Verified" : "Not Verified"}
                </span>
              </div>
              <div>
                <span className="text-gray-400">Account Status:</span>{" "}
                <span
                  className={
                    user.isBlocked ? "text-red-500" : "text-green-500"
                  }
                >
                  {user.isBlocked ? "Blocked" : "Active"}
                </span>
              </div>
            </div>
          )}
        </section>

        {/* Profiles Section */}
        <section className="mb-8 p-6 bg-gray-900 rounded-lg">
          <div className="flex justify-between items-center mb-4">
            <h2 className="text-2xl font-semibold">Profiles</h2>
            {profiles.length < 5 && (
              <Button
                onClick={() => setShowAddProfile(!showAddProfile)}
                className="bg-red-600 hover:bg-red-700"
              >
                {showAddProfile ? "Cancel" : "+ Add Profile"}
              </Button>
            )}
          </div>

          {showAddProfile && (
            <div className="mb-6 p-4 bg-gray-800 rounded-lg">
              <h3 className="text-lg font-semibold mb-4">Create New Profile</h3>
              <div className="space-y-4">
                <Input
                  type="text"
                  placeholder="Profile Name"
                  value={newProfileName}
                  onChange={(e) => setNewProfileName(e.target.value)}
                  className="bg-gray-700 text-white"
                />
                <select
                  value={newProfileAgeCategory}
                  onChange={(e) => setNewProfileAgeCategory(e.target.value)}
                  className="w-full p-2 bg-gray-700 text-white rounded"
                >
                  <option value="KIDS">Kids</option>
                  <option value="TEENS">Teens</option>
                  <option value="ADULTS">Adults</option>
                </select>
                <Button
                  onClick={handleAddProfile}
                  disabled={!newProfileName.trim()}
                  className="bg-red-600 hover:bg-red-700"
                >
                  Create Profile
                </Button>
              </div>
            </div>
          )}

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            {profiles.map((profile) => (
              <div
                key={profile.id}
                className="p-4 bg-gray-800 rounded-lg border border-gray-700"
              >
                <div className="flex justify-between items-start mb-2">
                  <h3 className="text-lg font-semibold">{profile.name}</h3>
                  {profiles.length > 1 && (
                    <button
                      onClick={() => handleDeleteProfile(profile.id)}
                      className="text-red-500 hover:text-red-600 text-sm"
                    >
                      Delete
                    </button>
                  )}
                </div>
                <p className="text-gray-400 text-sm">
                  Age Category: {profile.ageCategory}
                </p>
                {profile.hasPin && (
                  <p className="text-gray-400 text-sm mt-1">🔒 PIN Protected</p>
                )}
              </div>
            ))}
          </div>

          {profiles.length === 0 && (
            <p className="text-gray-400">No profiles yet. Create your first profile!</p>
          )}
        </section>

        {error && (
          <div className="p-4 bg-red-900/50 border border-red-500 rounded-lg text-red-200">
            {error}
          </div>
        )}
      </div>
    </div>
  );
}
