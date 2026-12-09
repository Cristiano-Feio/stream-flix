import React, { useState } from "react";
import { Button } from "../components/ui/button";
import { Input } from "../components/ui/input";
import { apiPost } from "../api/client";
import { Link, useNavigate } from "react-router-dom";

export function RegisterPage() {
    const [email, setEmail] = useState("");
    const [password, setPassword] = useState("");
    const [dateOfBirth, setDateOfBirth] = useState(""); // DD-MM-YYYY
    const [profileName, setProfileName] = useState("");
    const [error, setError] = useState<string | null>(null);
    const [success, setSuccess] = useState<string | null>(null);
    const [loading, setLoading] = useState(false);

    const navigate = useNavigate();

    const handleSubmit = async (e: React.FormEvent) => {
        e.preventDefault();
        setError(null);
        setSuccess(null);
        setLoading(true);

        try {
            // Backend expects: email, password, dateOfBirth (DD-MM-YYYY), optional profileName
            await apiPost("/auth/register", {
                email,
                password,
                dateOfBirth,
                profileName: profileName || undefined,
            });

            setSuccess(
                "Registration successful! Please verify your email before logging in."
            );

            // Redirect to login after a short delay
            setTimeout(() => navigate("/login"), 2000);
        } catch (err: any) {
            const errorMsg = err?.message || "Registration failed. Please try again.";
            setError(errorMsg);
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="min-h-screen w-full relative flex items-center justify-center bg-black">
            {/* Background */}
            <div className="absolute inset-0 opacity-50">
                <img
                    src="https://images.unsplash.com/photo-1574267432644-f74f8ec55440?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1920"
                    alt="Background"
                    className="w-full h-full object-cover"
                />
                <div className="absolute inset-0 bg-black/60" />
            </div>

            {/* Logo */}
            <div className="absolute top-0 left-0 px-4 py-6 md:px-12 md:py-8">
                <h1 className="text-red-600 text-3xl md:text-4xl tracking-tighter">
                    STREAMFLIX
                </h1>
            </div>

            {/* Register Form */}
            <div className="relative z-10 w-full max-w-md px-8 py-16 mx-4 bg-black/75 rounded">
                <h2 className="text-white text-3xl mb-8">Create Account</h2>

                <form onSubmit={handleSubmit} className="space-y-4">
                    {error && (
                        <div className="bg-red-900/50 border border-red-500 text-red-200 px-4 py-3 rounded text-sm">
                            {error}
                        </div>
                    )}
                    {success && (
                        <div className="bg-green-900/40 border border-green-600 text-green-200 px-4 py-3 rounded text-sm">
                            {success}
                        </div>
                    )}

                    <div>
                        <Input
                            type="email"
                            placeholder="Email"
                            value={email}
                            onChange={(e) => setEmail(e.target.value)}
                            className="w-full bg-[#333] border-none text-white placeholder:text-gray-400 h-12 px-4 rounded"
                            required
                            disabled={loading}
                        />
                    </div>

                    <div>
                        <Input
                            type="password"
                            placeholder="Password (min 12 chars, with uppercase, number, special)"
                            value={password}
                            onChange={(e) => setPassword(e.target.value)}
                            className="w-full bg-[#333] border-none text-white placeholder:text-gray-400 h-12 px-4 rounded"
                            required
                            disabled={loading}
                        />
                    </div>

                    <div>
                        <Input
                            type="text"
                            placeholder="Date of Birth (DD-MM-YYYY)"
                            value={dateOfBirth}
                            onChange={(e) => setDateOfBirth(e.target.value)}
                            className="w-full bg-[#333] border-none text-white placeholder:text-gray-400 h-12 px-4 rounded"
                            required
                            disabled={loading}
                        />
                    </div>

                    <div>
                        <Input
                            type="text"
                            placeholder="Profile Name (optional)"
                            value={profileName}
                            onChange={(e) => setProfileName(e.target.value)}
                            className="w-full bg-[#333] border-none text-white placeholder:text-gray-400 h-12 px-4 rounded"
                            disabled={loading}
                        />
                    </div>

                    <Button
                        type="submit"
                        disabled={loading}
                        className="w-full bg-red-600 hover:bg-red-700 text-white h-12 rounded disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        {loading ? "Creating Account..." : "Sign Up"}
                    </Button>
                </form>

                <div className="mt-16 text-gray-400">
                    <p>
                        Already have an account?{" "}
                        <Link to="/login" className="text-white hover:underline">
                            Sign in
                        </Link>
                        .
                    </p>
                </div>
            </div>
        </div>
    );
}
