import React from "react";

export function Footer() {
  return (
    <footer className="px-4 md:px-12 py-16 text-gray-400 border-t border-gray-800">
      <div className="max-w-6xl">
        <div className="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
          <div className="space-y-3">
            <a href="#" className="block hover:underline">FAQ</a>
            <a href="#" className="block hover:underline">Investor Relations</a>
            <a href="#" className="block hover:underline">Privacy</a>
            <a href="#" className="block hover:underline">Speed Test</a>
          </div>
          <div className="space-y-3">
            <a href="#" className="block hover:underline">Help Center</a>
            <a href="#" className="block hover:underline">Jobs</a>
            <a href="#" className="block hover:underline">Cookie Preferences</a>
            <a href="#" className="block hover:underline">Legal Notices</a>
          </div>
          <div className="space-y-3">
            <a href="#" className="block hover:underline">Account</a>
            <a href="#" className="block hover:underline">Ways to Watch</a>
            <a href="#" className="block hover:underline">Corporate Information</a>
            <a href="#" className="block hover:underline">Only on Streamflix</a>
          </div>
          <div className="space-y-3">
            <a href="#" className="block hover:underline">Media Center</a>
            <a href="#" className="block hover:underline">Terms of Use</a>
            <a href="#" className="block hover:underline">Contact Us</a>
          </div>
        </div>
        
        <div className="pt-4">
          <button className="border border-gray-400 px-4 py-2 mb-6 hover:border-white transition-colors">
            Service Code
          </button>
          <p className="text-sm">© 1997-2025 Streamflix, Inc.</p>
        </div>
      </div>
    </footer>
  );
}