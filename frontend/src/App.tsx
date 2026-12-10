import { useState } from "react";
import { useNavigate } from 'react-router-dom';
import { Header } from "./components/Header";
import { Footer } from "./components/Footer";
import { ProfileSelection } from "./pages/ProfileSelectionPage";
import { LoginPage } from "./pages/LoginPage";
import { HomePage } from "./pages/HomePage";
import { TVShowsPage } from "./pages/TVShowsPage";
import { MoviesPage } from "./pages/MoviesPage";
import { NewPopularPage } from "./pages/NewPopularPage";
import { MyListPage } from "./pages/MyListPage";
import { TitleDetailPage } from "./pages/TitleDetailPage";
import { AccountSettingsPage } from "./pages/AccountSettingsPage";
import { RegisterPage } from "./pages/RegisterPage";
import { BrowserRouter as Router, Routes, Route, Navigate } from 'react-router-dom';

function AppContent() {
  const [selectedProfile, setSelectedProfile] = useState<string | null>(null);
  const [isLoggedIn, setIsLoggedIn] = useState(false);
  const navigate = useNavigate();

  const handleLogin = () => {
    setIsLoggedIn(true);
    navigate("/profiles");
  };

  const handleLogout = () => {
    setIsLoggedIn(false);
    setSelectedProfile(null);
    navigate("/login");
  };

  const handleProfileSelect = (profileId: string) => {
    setSelectedProfile(profileId);
    navigate("/");
  };

  const handleSwitchProfile = () => {
    setSelectedProfile(null);
    navigate("/profiles");
  };


  return (
    <div className="min-h-screen bg-black">
      {isLoggedIn && selectedProfile && (
        <Header
          currentPage={""}          // Can remove this prop later or derive from route
          onNavigate={(page) => navigate(page === "home" ? "/" : `/${page}`)}    // will be replaced by <Link> or useNavigate
          onSwitchProfile={handleSwitchProfile}
          onLogout={handleLogout}
        />
      )}

      <Routes>
        <Route
          path="/login"
          element={
            isLoggedIn ? (
              <Navigate to="/profiles" replace />
            ) : (
              <LoginPage onLogin={handleLogin} />
            )
          }
        />

        <Route
          path="/register"
          element={
            isLoggedIn ? (
              <Navigate to="/profiles" replace />
            ) : (
              <RegisterPage />
            )
          }
        />

        <Route
          path="/profiles"
          element={
            !isLoggedIn ? (
              <Navigate to="/login" replace />
            ) : (
              <ProfileSelection onSelectProfile={handleProfileSelect} />
            )
          }
        />

        <Route
          path="/"
          element={
            !isLoggedIn || !selectedProfile ? (
              <Navigate to="/login" replace />
            ) : (
              <HomePage />
            )
          }
        />
        <Route
          path="/tv-shows"
          element={
            !isLoggedIn || !selectedProfile ? (
              <Navigate to="/login" replace />
            ) : (
              <TVShowsPage />
            )
          }
        />
        <Route
          path="/movies"
          element={
            !isLoggedIn || !selectedProfile ? (
              <Navigate to="/login" replace />
            ) : (
              <MoviesPage />
            )
          }
        />
        <Route
          path="/new-popular"
          element={
            !isLoggedIn || !selectedProfile ? (
              <Navigate to="/login" replace />
            ) : (
              <NewPopularPage />
            )
          }
        />
        <Route
          path="/my-list"
          element={
            !isLoggedIn || !selectedProfile ? (
              <Navigate to="/login" replace />
            ) : (
              <MyListPage />
            )
          }
        />

        <Route
          path="/titles/:id"
          element={<TitleDetailPage />}
        // !isLoggedIn || !selectedProfile ? (
        //   <Navigate to="/login" replace />
        // ) : (
        //   <TitleDetailPage />
        // )
        // } 
        />
        <Route
          path="/account-settings"
          element={
            !isLoggedIn ? (
              <Navigate to="/login" replace />
            ) : (
              <AccountSettingsPage />
            )
          }
        />
      </Routes>

      {isLoggedIn && selectedProfile && <Footer />}
    </div>
  );
}

export default function App() {
  return (
    <Router>
      <AppContent />
    </Router>
  );
}