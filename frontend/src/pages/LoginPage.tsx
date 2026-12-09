import React, { useState } from "react";
import { Button } from "../components/ui/button";
import { Input } from "../components/ui/input";
import { apiPost } from "../api/client";
import { Link } from "react-router-dom";

interface LoginPageProps {
  onLogin: () => void;
}

export function LoginPage({ onLogin }: LoginPageProps) {
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [error, setError] = useState<string | null>(null);
  const [loading, setLoading] = useState(false);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setError(null);
    setLoading(true);

    try {
      // was using /login but API endpoint is /auth/login
      const data = await apiPost("/auth/login", { email, password });

      // save token to localStorage (teammate handling this part)
      localStorage.setItem("authToken", data.token);

      onLogin();
    } catch (err: any) {
      console.error("Login error:", err);

      // show error to user
      const errorMsg = err.message || "Login failed";

      if (err.status === 401 || errorMsg.includes("Invalid credentials")) {
        setError("Invalid email or password. Please try again.");
      } else if (err.status === 403) {
        if (errorMsg.includes("verify")) {
          setError("Please verify your email before logging in.");
        } else if (errorMsg.includes("blocked")) {
          setError("Your account has been blocked.");
        } else {
          setError(errorMsg || "Access denied.");
        }
      } else if (err.status === 400) {
        setError(errorMsg || "Please enter both email and password.");
      } else {
        setError(errorMsg || "Login failed. Please try again.");
      }
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="min-h-screen w-full relative flex items-center justify-center bg-black">
      {/* Background Image */}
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

      {/* Login Form */}
      <div className="relative z-10 w-full max-w-md px-8 py-16 mx-4 bg-black/75 rounded">
        <h2 className="text-white text-3xl mb-8">Sign In</h2>

        <form onSubmit={handleSubmit} className="space-y-4">
          {error && (
            <div className="bg-red-900/50 border border-red-500 text-red-200 px-4 py-3 rounded text-sm">
              {error}
            </div>
          )}

          <div>
            <Input
              type="email"
              placeholder="Email or phone number"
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
              placeholder="Password"
              value={password}
              onChange={(e) => setPassword(e.target.value)}
              className="w-full bg-[#333] border-none text-white placeholder:text-gray-400 h-12 px-4 rounded"
              required
              disabled={loading}
            />
          </div>

          <Button
            type="submit"
            disabled={loading}
            className="w-full bg-red-600 hover:bg-red-700 text-white h-12 rounded disabled:opacity-50 disabled:cursor-not-allowed"
          >
            {loading ? "Signing In..." : "Sign In"}
          </Button>

          <div className="flex items-center justify-between text-sm">
            <label className="flex items-center text-gray-400">
              <input type="checkbox" className="mr-2" />
              Remember me
            </label>
            <a href="#" className="text-gray-400 hover:underline">
              Need help?
            </a>
          </div>
        </form>

        <div className="mt-16 text-gray-400">
          <p>
            New to Streamflix?{" "}
            <Link to="/register" className="text-white hover:underline">
              Sign up now
            </Link>
            .
          </p>
        </div>

        <p className="mt-4 text-xs text-gray-500">
          This page is protected by Google reCAPTCHA to ensure you're not a bot.
        </p>
      </div>
    </div>
  );
}
