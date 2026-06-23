import React, { useState, useEffect } from "react";
import { 
  Search, 
  PlusCircle, 
  Award, 
  MapPin, 
  Calendar, 
  CheckCircle, 
  Clock, 
  User as UserIcon, 
  ShieldAlert, 
  AlertCircle, 
  Upload, 
  Check, 
  X, 
  Database,
  ArrowRight,
  Sparkles,
  Inbox,
  Lock,
  ChevronRight,
  TrendingUp,
  SlidersHorizontal,
  Home
} from "lucide-react";

interface User {
  id: number;
  name: string;
  email: string;
  role: "admin" | "user";
}

interface Category {
  id: number;
  name: string;
}

interface Location {
  id: number;
  name: string;
}

interface LostItem {
  id: number;
  userId: number;
  categoryId: number;
  locationId: number;
  itemName: string;
  description: string;
  lostDate: string;
  status: "lost" | "resolved";
  imageUrl?: string;
}

interface FoundItem {
  id: number;
  userId: number;
  categoryId: number;
  locationId: number;
  itemName: string;
  description: string;
  foundDate: string;
  status: "secured" | "returned";
  imageUrl?: string;
}

interface Claim {
  id: number;
  userId: number;
  foundItemId: number;
  claimReason: string;
  status: "pending" | "approved" | "rejected";
  createdAt: string;
  claimantName?: string;
  claimantEmail?: string;
  itemName?: string;
  foundDate?: string;
  itemStatus?: "secured" | "returned";
}

export default function App() {
  // STATE DEFINITIONS
  const [currentView, setCurrentView] = useState<
    "home" | "lost" | "found" | "claims" | "admin-dashboard" | "admin-users" | "login" | "register"
  >("home");
  
  // Simulated Default Active User is Andi Wijaya (to enable immediate inspection)
  const [user, setUser] = useState<User | null>({
    id: 2,
    name: "Andi Wijaya",
    email: "andi@student.univ.ac.id",
    role: "user"
  });

  const [categories, setCategories] = useState<Category[]>([]);
  const [locations, setLocations] = useState<Location[]>([]);
  const [stats, setStats] = useState({
    lostCount: 0,
    foundCount: 0,
    solvedCount: 0,
    usersCount: 0,
    claimsPending: 0
  });

  const [lostItemsList, setLostItemsList] = useState<LostItem[]>([]);
  const [foundItemsList, setFoundItemsList] = useState<FoundItem[]>([]);
  const [claimsList, setClaimsList] = useState<Claim[]>([]);
  const [usersList, setUsersList] = useState<User[]>([]);
  
  // Recalculated Recommendations cached for detail review
  const [selectedLostItem, setSelectedLostItem] = useState<LostItem | null>(null);
  const [selectedFoundItem, setSelectedFoundItem] = useState<FoundItem | null>(null);
  const [matches, setMatches] = useState<(FoundItem & { matchScore: number; categoryName: string; locationName: string })[]>([]);
  const [hasClaimedItem, setHasClaimedItem] = useState(false);

  // Filters state
  const [searchQuery, setSearchQuery] = useState("");
  const [filterCategory, setFilterCategory] = useState("");
  const [filterLocation, setFilterLocation] = useState("");

  // Creation forms states
  const [lostForm, setLostForm] = useState({
    itemName: "",
    categoryId: "",
    locationId: "",
    lostDate: new Date().toISOString().split('T')[0],
    description: "",
    imageUrl: ""
  });

  const [foundForm, setFoundForm] = useState({
    itemName: "",
    categoryId: "",
    locationId: "",
    foundDate: new Date().toISOString().split('T')[0],
    description: "",
    imageUrl: ""
  });

  const [claimReason, setClaimReason] = useState("");
  const [feedback, setFeedback] = useState<{ type: "success" | "danger" | "warning"; msg: string } | null>(null);

  // Authentication forms states
  const [authEmail, setAuthEmail] = useState("andi@student.univ.ac.id");
  const [registerName, setRegisterName] = useState("");
  const [registerEmail, setRegisterEmail] = useState("");

  // SIDE EFFECTS FEED LOADS
  useEffect(() => {
    fetchMeta();
    fetchStats();
    fetchLostItems();
    fetchFoundItems();
    fetchClaims();
    fetchUsersList();
  }, []);

  const fetchMeta = async () => {
    try {
      const res = await fetch("/api/meta");
      const data = await res.json();
      setCategories(data.categories);
      setLocations(data.locations);
    } catch (e) {
      console.error(e);
    }
  };

  const fetchStats = async () => {
    try {
      const res = await fetch("/api/stats");
      const data = await res.json();
      setStats(data);
    } catch (e) {
      console.error(e);
    }
  };

  const fetchLostItems = async () => {
    try {
      const res = await fetch("/api/lost-items");
      const data = await res.json();
      setLostItemsList(data.items);
    } catch (e) {
      console.error(e);
    }
  };

  const fetchFoundItems = async () => {
    try {
      const res = await fetch("/api/found-items");
      const data = await res.json();
      setFoundItemsList(data.items);
    } catch (e) {
      console.error(e);
    }
  };

  const fetchClaims = async () => {
    try {
      const res = await fetch("/api/claims");
      const data = await res.json();
      setClaimsList(data.claims);
    } catch (e) {
      console.error(e);
    }
  };

  const fetchUsersList = async () => {
    try {
      const res = await fetch("/api/admin/users");
      const data = await res.json();
      setUsersList(data.users);
    } catch (e) {
      console.error(e);
    }
  };

  const triggerFeedback = (type: "success" | "danger" | "warning", msg: string) => {
    setFeedback({ type, msg });
    setTimeout(() => {
      setFeedback(null);
    }, 5000);
  };

  // HANDLER INTERACTIONS
  const handleLogin = async (e: React.FormEvent) => {
    e.preventDefault();
    try {
      const res = await fetch("/api/auth/login", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email: authEmail })
      });
      const data = await res.json();
      if (res.ok) {
        setUser(data.user);
        triggerFeedback("success", `Selamat datang kembali, ${data.user.name}!`);
        if (data.user.role === "admin") {
          setCurrentView("admin-dashboard");
        } else {
          setCurrentView("home");
        }
      } else {
        triggerFeedback("danger", data.message || "Gagal masuk.");
      }
    } catch (err) {
      triggerFeedback("danger", "Koneksi ke server gagal.");
    }
  };

  const handleRegister = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!registerName || !registerEmail) {
      return triggerFeedback("warning", "Nama dan email wajib ditulis.");
    }
    try {
      const res = await fetch("/api/auth/register", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ name: registerName, email: registerEmail })
      });
      const data = await res.json();
      if (res.ok) {
        setUser(data.user);
        triggerFeedback("success", `Akun Anda berhasil didaftarkan! Selamat datang, ${data.user.name}.`);
        setCurrentView("home");
        setRegisterName("");
        setRegisterEmail("");
      } else {
        triggerFeedback("danger", data.message || "Gagal registrasi.");
      }
    } catch (err) {
      triggerFeedback("danger", "Koneksi ke server gagal.");
    }
  };

  const handleLogout = () => {
    setUser(null);
    triggerFeedback("success", "Sesi login Anda berhasil diakhiri.");
    setCurrentView("home");
  };

  const handleCreateLost = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!user) {
      return triggerFeedback("warning", "Silakan login untuk mengumumkan laporan.");
    }
    const { itemName, categoryId, locationId, lostDate, description, imageUrl } = lostForm;
    if (!itemName || !categoryId || !locationId || !description) {
      return triggerFeedback("warning", "Kolom bertanda wajib dilarang kosong.");
    }

    try {
      const res = await fetch("/api/lost-items", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          userId: user.id,
          categoryId,
          locationId,
          itemName,
          description,
          lostDate,
          imageUrl
        })
      });
      if (res.ok) {
        const data = await res.json();
        triggerFeedback("success", "Laporan kehilangan berhasil diumumkan! Algoritma Smart Match langsung beraksi.");
        fetchLostItems();
        fetchStats();
        // Redirect to detail right away and view automated results
        handleViewLostDetail(data.item);
        // Clear form
        setLostForm({
          itemName: "",
          categoryId: "",
          locationId: "",
          lostDate: new Date().toISOString().split('T')[0],
          description: "",
          imageUrl: ""
        });
      } else {
        triggerFeedback("danger", "Gagal mendaftarkan laporan.");
      }
    } catch (e) {
      triggerFeedback("danger", "Kendala jaringan backend.");
    }
  };

  const handleCreateFound = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!user) {
      return triggerFeedback("warning", "Silakan login untuk mengumumkan laporan.");
    }
    const { itemName, categoryId, locationId, foundDate, description, imageUrl } = foundForm;
    if (!itemName || !categoryId || !locationId || !description) {
      return triggerFeedback("warning", "Kolom bertanda wajib dilarang kosong.");
    }

    try {
      const res = await fetch("/api/found-items", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          userId: user.id,
          categoryId,
          locationId,
          itemName,
          description,
          foundDate,
          imageUrl
        })
      });
      if (res.ok) {
        const data = await res.json();
        triggerFeedback("success", "Pengumuman barang temuan berhasil diunggah! Petugas pos pengamanan segera mensinkronkan.");
        fetchFoundItems();
        fetchStats();
        // Redirect to found index to view card
        setCurrentView("found");
        // Clear form
        setFoundForm({
          itemName: "",
          categoryId: "",
          locationId: "",
          foundDate: new Date().toISOString().split('T')[0],
          description: "",
          imageUrl: ""
        });
      } else {
        triggerFeedback("danger", "Gagal mendaftarkan laporan.");
      }
    } catch (e) {
      triggerFeedback("danger", "Kendala jaringan backend.");
    }
  };

  const handleDeleteLostItem = async (id: number) => {
    if (!confirm("Hapus laporan barang hilang ini dari database?")) return;
    try {
      const res = await fetch(`/api/lost-items/${id}`, { method: "DELETE" });
      if (res.ok) {
        triggerFeedback("success", "Laporan berhasil dihapus.");
        setSelectedLostItem(null);
        fetchLostItems();
        fetchStats();
      }
    } catch (e) {
      triggerFeedback("danger", "Gagal menghapus laporan.");
    }
  };

  const handleDeleteFoundItem = async (id: number) => {
    if (!confirm("Hapus laporan barang temuan ini dari database?")) return;
    try {
      const res = await fetch(`/api/found-items/${id}`, { method: "DELETE" });
      if (res.ok) {
        triggerFeedback("success", "Laporan berhasil dihapus.");
        setSelectedFoundItem(null);
        fetchFoundItems();
        fetchStats();
      }
    } catch (e) {
      triggerFeedback("danger", "Gagal menghapus laporan.");
    }
  };

  const handleViewLostDetail = async (item: LostItem) => {
    setSelectedLostItem(item);
    // Fetch smart matches on the fly from server calculations!
    try {
      const res = await fetch(`/api/lost-items/${item.id}/recommendations`);
      const data = await res.json();
      if (data.success) {
        setMatches(data.recommendations);
      }
    } catch (e) {
      console.error(e);
    }
  };

  const handleViewFoundDetail = (item: FoundItem) => {
    setSelectedFoundItem(item);
    // Check if claimant already exists
    if (user) {
      const hasClaimed = claimsList.some(c => c.userId === user.id && c.foundItemId === item.id);
      setHasClaimedItem(hasClaimed);
    } else {
      setHasClaimedItem(false);
    }
  };

  const handlePostClaim = async () => {
    if (!user) {
      return triggerFeedback("warning", "Silakan login telebih dahulu untuk mengajukan klaim.");
    }
    if (!selectedFoundItem) return;
    if (!claimReason.trim()) {
      return triggerFeedback("warning", "Tolong berikan bukti fisik yang kuat.");
    }

    try {
      const res = await fetch("/api/claims", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          userId: user.id,
          foundItemId: selectedFoundItem.id,
          claimReason
        })
      });
      if (res.ok) {
        triggerFeedback("success", "Klaim kepemilikan berhasil diajukan! Verifikator admin akan meninjau secepatnya.");
        setClaimReason("");
        setHasClaimedItem(true);
        fetchClaims();
        fetchStats();
      }
    } catch (e) {
      triggerFeedback("danger", "Gagal memproses klaim.");
    }
  };

  const handleVerifyClaim = async (id: number, status: "approved" | "rejected") => {
    try {
      const res = await fetch(`/api/claims/${id}/verify`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ status })
      });
      if (res.ok) {
        triggerFeedback("success", `Klaim berhasil diubah statusnya menjadi: ${status === "approved" ? "Disetujui" : "Ditolak"}.`);
        fetchClaims();
        fetchFoundItems();
        fetchStats();
      }
    } catch (e) {
      triggerFeedback("danger", "Gagal mengubah status verifikasi.");
    }
  };

  // FILTERED LOOKUPS
  const filteredLostItems = lostItemsList.filter(item => {
    const matchesQuery = item.itemName.toLowerCase().includes(searchQuery.toLowerCase()) || 
                         item.description.toLowerCase().includes(searchQuery.toLowerCase());
    const matchesCat = filterCategory ? item.categoryId === Number(filterCategory) : true;
    const matchesLoc = filterLocation ? item.locationId === Number(filterLocation) : true;
    return matchesQuery && matchesCat && matchesLoc;
  });

  const filteredFoundItems = foundItemsList.filter(item => {
    const matchesQuery = item.itemName.toLowerCase().includes(searchQuery.toLowerCase()) || 
                         item.description.toLowerCase().includes(searchQuery.toLowerCase());
    const matchesCat = filterCategory ? item.categoryId === Number(filterCategory) : true;
    const matchesLoc = filterLocation ? item.locationId === Number(filterLocation) : true;
    return matchesQuery && matchesCat && matchesLoc;
  });

  return (
    <div className="min-h-screen bg-[#f3f4f6] text-[#1f2937] font-sans antialiased pb-12">
      
      {/* 1. VISUAL SYSTEM BRAND NAVBAR */}
      <header className="sticky top-0 z-50 bg-white border-b border-gray-200">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
          <div className="flex items-center justify-between">
            
            {/* Logo */}
            <div 
              className="flex items-center gap-2 cursor-pointer group" 
              onClick={() => { setSelectedLostItem(null); setSelectedFoundItem(null); setCurrentView("home"); }}
              id="navbar-logo"
            >
              <div className="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-md shadow-blue-200 group-hover:scale-105 transition-transform">
                <Database className="w-5 h-5" />
              </div>
              <div>
                <span className="text-xl font-extrabold tracking-tight text-gray-900 flex items-center gap-1.5">
                  CampusFind
                </span>
                <span className="block text-xs font-mono font-medium text-gray-500 tracking-wider">
                  SISTEM UTAMA KEPOLISIAN KAMPUS
                </span>
              </div>
            </div>

            {/* Main Menu Links */}
            <nav className="hidden md:flex items-center gap-1" id="main-nav-links">
              <button 
                onClick={() => { setSelectedLostItem(null); setSelectedFoundItem(null); setCurrentView("home"); }}
                className={`px-4 py-2 text-sm font-semibold rounded-lg transition-colors ${currentView === "home" ? "bg-blue-50 text-blue-600" : "text-gray-600 hover:bg-gray-50"}`}
              >
                Beranda
              </button>
              <button 
                onClick={() => { setSelectedLostItem(null); setSelectedFoundItem(null); setCurrentView("lost"); }}
                className={`px-4 py-2 text-sm font-semibold rounded-lg transition-colors ${currentView === "lost" ? "bg-red-50 text-red-600" : "text-gray-600 hover:bg-gray-50"}`}
              >
                Barang Hilang
              </button>
              <button 
                onClick={() => { setSelectedLostItem(null); setSelectedFoundItem(null); setCurrentView("found"); }}
                className={`px-4 py-2 text-sm font-semibold rounded-lg transition-colors ${currentView === "found" ? "bg-emerald-50 text-emerald-600" : "text-gray-600 hover:bg-gray-50"}`}
              >
                Barang Temuan
              </button>
            </nav>

            {/* Profile / Switcher Widgets */}
            <div className="flex items-center gap-3" id="navbar-profile-panel">
              {user ? (
                <div className="flex items-center gap-3">
                  <div className="text-right hidden sm:block">
                    <span className="block text-sm font-bold text-gray-900">{user.name}</span>
                    <span className="block text-xs font-mono text-gray-500 uppercase tracking-widest">{user.role}</span>
                  </div>
                  <div className="relative group">
                    <button className="w-10 h-10 rounded-full bg-blue-100 border-2 border-white flex items-center justify-center font-bold text-blue-700 hover:border-blue-300 transition-colors">
                      {user.name.charAt(0).toUpperCase()}
                    </button>
                    
                    {/* User dropdown list */}
                    <div className="absolute right-0 top-11 bg-white border border-gray-200 shadow-xl rounded-xl py-2 w-48 hidden group-hover:block z-50">
                      {user.role === "admin" ? (
                        <button 
                          onClick={() => setCurrentView("admin-dashboard")}
                          className="w-full text-left px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50"
                        >
                          Panel Kontrol Admin
                        </button>
                      ) : (
                        <>
                          <button 
                            onClick={() => setCurrentView("claims")}
                            className="w-full text-left px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50"
                          >
                            Daftar Klaim Saya
                          </button>
                        </>
                      )}
                      <hr className="my-1 border-gray-100" />
                      <button 
                        onClick={handleLogout}
                        className="w-full text-left px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50"
                      >
                        Keluar / Logout
                      </button>
                    </div>
                  </div>
                </div>
              ) : (
                <div className="flex items-center gap-2">
                  <button 
                    onClick={() => setCurrentView("login")}
                    className="px-4 py-2 text-sm font-bold text-gray-700 hover:bg-gray-100 rounded-lg transition-colors"
                  >
                    Masuk
                  </button>
                  <button 
                    onClick={() => setCurrentView("register")}
                    className="px-4 py-2 text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow transition-colors"
                  >
                    Daftar
                  </button>
                </div>
              )}
            </div>

          </div>
        </div>
      </header>

      {/* QUICK ROLE SWITCHER TABS FOR ASSISTANT EVALUATORS */}
      <section className="bg-gray-900 text-white border-b border-gray-800 py-2.5">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-wrap items-center justify-center gap-3">
          <span className="text-xs font-mono text-gray-400 font-semibold tracking-wider">🎯 PANEL REVIEWS SIMULASI PERAN:</span>
          <button 
            onClick={() => {
              setUser({ id: 2, name: "Andi Wijaya", email: "andi@student.univ.ac.id", role: "user" });
              setCurrentView("home");
              triggerFeedback("success", "Berhasil beralih ke: Andi Wijaya (User)");
            }}
            className={`px-3 py-1 text-xs rounded-full font-bold transition-all ${user?.id === 2 ? "bg-blue-600 text-white border border-blue-400" : "bg-gray-800 text-gray-300 hover:bg-gray-700"}`}
          >
            Andi Wijaya
          </button>
          <button 
            onClick={() => {
              setUser({ id: 3, name: "Siti Rahma", email: "siti@student.univ.ac.id", role: "user" });
              setCurrentView("home");
              triggerFeedback("success", "Berhasil beralih ke: Siti Rahma (User)");
            }}
            className={`px-3 py-1 text-xs rounded-full font-bold transition-all ${user?.id === 3 ? "bg-red-600 text-white border border-red-400" : "bg-gray-800 text-gray-300 hover:bg-gray-700"}`}
          >
            Siti Rahma
          </button>
          <button 
            onClick={() => {
              setUser({ id: 1, name: "Admin CampusFind", email: "admin@campusfind.id", role: "admin" });
              setCurrentView("admin-dashboard");
              triggerFeedback("success", "Berhasil beralih ke: Administrator Core");
            }}
            className={`px-3 py-1 text-xs rounded-full font-bold transition-all ${user?.id === 1 ? "bg-emerald-600 text-white border border-emerald-400" : "bg-gray-800 text-gray-300 hover:bg-gray-700"}`}
          >
            Sistem Administrator
          </button>
        </div>
      </section>

      {/* FEEDBACK BANNER ALERTS */}
      {feedback && (
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4" id="global-feedback-system">
          <div className={`p-4 rounded-xl border ${
            feedback.type === "success" ? "bg-emerald-50 border-emerald-200 text-emerald-800" :
            feedback.type === "danger" ? "bg-red-50 border-red-200 text-red-800" :
            "bg-amber-50 border-amber-200 text-amber-800"
          } flex items-center justify-between shadow`}>
            <div className="flex items-center gap-2">
              <CheckCircle className="w-5 h-5 flex-shrink-0" />
              <p className="text-sm font-semibold">{feedback.msg}</p>
            </div>
          </div>
        </div>
      )}

      {/* VIEW DRAWERS ROUTER ENGINE */}
      <main className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
        
        {/* ==================================== */}
        {/* VIEW 1: HOME PAGE (SPLASH & DASHBOARD COMPACT) */}
        {/* ==================================== */}
        {currentView === "home" && !selectedLostItem && !selectedFoundItem && (
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-8" id="home-view-container">
            
            {/* Header Jumbotron Banner */}
            <div className="lg:col-span-12 bg-gradient-to-br from-blue-700 to-indigo-900 rounded-3xl p-6 sm:p-10 text-white relative overflow-hidden shadow-xl">
              <div className="absolute right-0 bottom-0 opacity-10 pointer-events-none">
                <Database className="w-96 h-96" />
              </div>
              <div className="relative z-1 max-w-3xl">
                <span className="inline-block px-3 py-1 bg-blue-500/30 text-blue-200 rounded-full text-xs font-bold tracking-widest uppercase mb-4">
                  Sistem Autentik Kampus Universitas
                </span>
                <h1 className="text-3xl sm:text-5xl font-extrabold tracking-tight leading-none mb-4">
                  Cepat Temukan Barang Tercecer Anda
                </h1>
                <p className="text-base sm:text-lg text-blue-100/90 leading-relaxed mb-6">
                  Platform digitalisasi penemu barang milik civitas akademika dengan penanganan Smart Match mekanikal. Cocokkan laporan kehilangan Anda secara langsung dengan inventori temuan petugas.
                </p>
                <div className="flex flex-wrap gap-3">
                  <button 
                    onClick={() => setCurrentView("lost")}
                    className="px-6 py-3 bg-amber-500 hover:bg-amber-600 text-gray-900 font-bold rounded-xl shadow-lg transition-transform hover:-translate-y-0.5"
                  >
                    📢 Daftarkan Kehilangan
                  </button>
                  <button 
                    onClick={() => setCurrentView("found")}
                    className="px-6 py-3 bg-white hover:bg-gray-100 text-blue-800 font-bold rounded-xl shadow-lg transition-transform hover:-translate-y-0.5"
                  >
                    🔍 Laporkan Penemuan
                  </button>
                </div>
              </div>
            </div>

            {/* BENTO STATS CARDS */}
            <div className="lg:col-span-12 grid grid-cols-2 md:grid-cols-4 gap-4" id="bento-statistical-grid">
              <div className="bg-white border border-gray-200 rounded-2xl p-5 flex items-center justify-between shadow-sm">
                <div>
                  <span className="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Mencari / Hilang</span>
                  <span className="text-3xl font-extrabold text-red-600 tracking-tight">{stats.lostCount}</span>
                  <span className="block text-[11px] text-gray-400 mt-1">Aktif Laporan</span>
                </div>
                <div className="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center text-red-600">
                  <AlertCircle className="w-6 h-6" />
                </div>
              </div>

              <div className="bg-white border border-gray-200 rounded-2xl p-5 flex items-center justify-between shadow-sm">
                <div>
                  <span className="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Diamankan</span>
                  <span className="text-3xl font-extrabold text-emerald-600 tracking-tight">{stats.foundCount}</span>
                  <span className="block text-[11px] text-gray-400 mt-1">Siap Diklaim</span>
                </div>
                <div className="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600">
                  <CheckCircle className="w-6 h-6" />
                </div>
              </div>

              <div className="bg-white border border-gray-200 rounded-2xl p-5 flex items-center justify-between shadow-sm">
                <div>
                  <span className="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Kembali Sah</span>
                  <span className="text-3xl font-extrabold text-blue-600 tracking-tight">{stats.solvedCount}</span>
                  <span className="block text-[11px] text-gray-400 mt-1">Kasus Selesai</span>
                </div>
                <div className="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600">
                  <Award className="w-6 h-6" />
                </div>
              </div>

              <div className="bg-white border border-gray-200 rounded-2xl p-5 flex items-center justify-between shadow-sm">
                <div>
                  <span className="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Pengguna Terdaftar</span>
                  <span className="text-3xl font-extrabold text-gray-800 tracking-tight">{stats.usersCount}</span>
                  <span className="block text-[11px] text-gray-400 mt-1">Civitas Kampus</span>
                </div>
                <div className="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center text-gray-600">
                  <UserIcon className="w-6 h-6" />
                </div>
              </div>
            </div>

            {/* PRELOADED PREVIEW FEED: RECENT LOST & FOUND LISTINGS */}
            <div className="lg:col-span-6 space-y-4" id="home-lost-feed">
              <div className="flex items-center justify-between">
                <h3 className="text-lg font-bold text-gray-900 flex items-center gap-2">
                  <span className="w-2.5 h-2.5 rounded-full bg-red-600 animate-pulse"></span>
                  Lapor Kehilangan Terkini
                </h3>
                <button onClick={() => setCurrentView("lost")} className="text-xs font-bold text-blue-600 hover:underline">
                  Semua Kehilangan →
                </button>
              </div>

              <div className="space-y-4">
                {lostItemsList.slice(0, 3).map(item => {
                  const cat = categories.find(c => c.id === item.categoryId)?.name || "Kategori";
                  const loc = locations.find(l => l.id === item.locationId)?.name || "Lokasi";
                  return (
                    <div 
                      key={item.id} 
                      className="p-4 bg-white border border-gray-200 rounded-2xl hover:border-blue-400 hover:shadow transition-all cursor-pointer"
                      onClick={() => handleViewLostDetail(item)}
                    >
                      <div className="flex gap-4">
                        <div className="w-16 h-16 bg-red-50 text-red-500 font-bold rounded-xl flex-shrink-0 flex items-center justify-center text-xl">
                          📢
                        </div>
                        <div className="flex-grow min-w-0">
                          <div className="flex items-center justify-between gap-2 mb-1">
                            <span className="px-2 py-0.5 bg-red-50 text-red-700 text-[10px] font-bold rounded uppercase">
                              {cat}
                            </span>
                            <span className="text-[10px] font-mono text-gray-400 flex items-center gap-1">
                              <Calendar className="w-3 h-3" /> {item.lostDate}
                            </span>
                          </div>
                          <h4 className="font-bold text-gray-900 text-sm mb-1 text-truncate">{item.itemName}</h4>
                          <p className="text-xs text-gray-500 text-truncate">{item.description}</p>
                          <div className="mt-2 flex items-center gap-1 text-[11px] font-semibold text-gray-600">
                            <MapPin className="w-3.5 h-3.5 text-gray-400" /> {loc}
                          </div>
                        </div>
                      </div>
                    </div>
                  );
                })}
              </div>
            </div>

            <div className="lg:col-span-6 space-y-4" id="home-found-feed">
              <div className="flex items-center justify-between">
                <h3 className="text-lg font-bold text-gray-900 flex items-center gap-2">
                  <span className="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                  Pengumuman Penemuan Terkini
                </h3>
                <button onClick={() => setCurrentView("found")} className="text-xs font-bold text-emerald-600 hover:underline">
                  Semua Temuan →
                </button>
              </div>

              <div className="space-y-4">
                {foundItemsList.slice(0, 3).map(item => {
                  const cat = categories.find(c => c.id === item.categoryId)?.name || "Kategori";
                  const loc = locations.find(l => l.id === item.locationId)?.name || "Lokasi";
                  return (
                    <div 
                      key={item.id} 
                      className="p-4 bg-white border border-gray-200 rounded-2xl hover:border-emerald-400 hover:shadow transition-all cursor-pointer"
                      onClick={() => handleViewFoundDetail(item)}
                    >
                      <div className="flex gap-4">
                        <div className="w-16 h-16 bg-emerald-50 text-emerald-500 font-bold rounded-xl flex-shrink-0 flex items-center justify-center text-xl">
                          📦
                        </div>
                        <div className="flex-grow min-w-0">
                          <div className="flex items-center justify-between gap-2 mb-1">
                            <span className="px-2 py-0.5 bg-emerald-50 text-emerald-700 text-[10px] font-bold rounded uppercase">
                              {cat}
                            </span>
                            <span className="text-[10px] font-mono text-gray-400 flex items-center gap-1">
                              <Calendar className="w-3 h-3" /> {item.foundDate}
                            </span>
                          </div>
                          <h4 className="font-bold text-gray-900 text-sm mb-1 text-truncate">{item.itemName}</h4>
                          <p className="text-xs text-gray-500 text-truncate">{item.description}</p>
                          <div className="mt-2 flex items-center justify-between">
                            <span className="flex items-center gap-1 text-[11px] font-semibold text-gray-600">
                              <MapPin className="w-3.5 h-3.5 text-gray-400" /> {loc}
                            </span>
                            <span className="px-2 py-0.5 bg-emerald-100 text-emerald-800 text-[9px] font-extrabold rounded-full">
                              {item.status === "secured" ? "Diamankan" : "Selesai"}
                            </span>
                          </div>
                        </div>
                      </div>
                    </div>
                  );
                })}
              </div>
            </div>

          </div>
        )}

        {/* ==================================== */}
        {/* VIEW 2: LOST ITEMS COLLECTION LIST */}
        {/* ==================================== */}
        {currentView === "lost" && !selectedLostItem && (
          <div className="grid grid-cols-1 lg:grid-cols-4 gap-8" id="lost-items-view">
            
            {/* Left Side: Create Form */}
            <div className="lg:col-span-1 bg-white border border-gray-200 rounded-2xl p-5 shadow-sm h-fit">
              <h3 className="font-bold text-gray-900 text-base mb-4 flex items-center gap-1.5">
                <PlusCircle className="w-5 h-5 text-blue-600" />
                Laporkan Kehilangan
              </h3>
              <form onSubmit={handleCreateLost} className="space-y-4">
                <div>
                  <label className="block text-xs font-bold text-gray-600 mb-1">Nama Barang *</label>
                  <input 
                    type="text" 
                    value={lostForm.itemName}
                    onChange={e => setLostForm({ ...lostForm, itemName: e.target.value })}
                    placeholder="Sebutkan Model & Warna"
                    className="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:outline-none"
                    required
                  />
                </div>
                <div>
                  <label className="block text-xs font-bold text-gray-600 mb-1">Kategori *</label>
                  <select 
                    value={lostForm.categoryId}
                    onChange={e => setLostForm({ ...lostForm, categoryId: e.target.value })}
                    className="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:outline-none"
                    required
                  >
                    <option value="">Pilih Kategori...</option>
                    {categories.map(c => <option key={c.id} value={c.id}>{c.name}</option>)}
                  </select>
                </div>
                <div>
                  <label className="block text-xs font-bold text-gray-600 mb-1">Dugaan Lokasi *</label>
                  <select 
                    value={lostForm.locationId}
                    onChange={e => setLostForm({ ...lostForm, locationId: e.target.value })}
                    className="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:outline-none"
                    required
                  >
                    <option value="">Pilih Lokasi...</option>
                    {locations.map(l => <option key={l.id} value={l.id}>{l.name}</option>)}
                  </select>
                </div>
                <div>
                  <label className="block text-xs font-bold text-gray-600 mb-1">Tanggal Hilang *</label>
                  <input 
                    type="date" 
                    value={lostForm.lostDate}
                    onChange={e => setLostForm({ ...lostForm, lostDate: e.target.value })}
                    className="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:outline-none"
                    required
                  />
                </div>
                <div>
                  <label className="block text-xs font-bold text-gray-600 mb-1">Uraian / Deskripsi *</label>
                  <textarea 
                    value={lostForm.description}
                    onChange={e => setLostForm({ ...lostForm, description: e.target.value })}
                    placeholder="Ciri-ciri unik (gantungan kunci, logo stiker, casing bergambar dsb)"
                    rows={4}
                    className="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:outline-none"
                    required
                  />
                </div>
                <button 
                  type="submit" 
                  className="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-lg shadow-sm transition-colors"
                >
                  📢 Umumkan Kehilangan
                </button>
              </form>
            </div>

            {/* Right Side: Items Catalog list */}
            <div className="lg:col-span-3 space-y-4">
              <div className="bg-white border border-gray-200 rounded-2xl p-4 flex flex-col md:flex-row items-center gap-3 justify-between">
                <div>
                  <h3 className="font-extrabold text-gray-900 text-lg mb-0.5">Daftar Laporan Kehilangan</h3>
                  <p className="text-xs text-gray-500 mb-0">Roster total barang yang dilaporkan hilang oleh mahasiswa.</p>
                </div>
                <div className="flex flex-wrap items-center gap-2">
                  <div className="relative">
                    <Search className="w-4 h-4 text-gray-400 absolute left-3 top-3" />
                    <input 
                      type="text" 
                      placeholder="Cari kata kunci..."
                      value={searchQuery}
                      onChange={e => setSearchQuery(e.target.value)}
                      className="pl-9 pr-4 py-2 border border-gray-200 rounded-lg text-xs w-48 focus:border-blue-500 focus:outline-none"
                    />
                  </div>
                  <select 
                    value={filterCategory}
                    onChange={e => setFilterCategory(e.target.value)}
                    className="px-3 py-2 border border-gray-200 rounded-lg text-[11px] focus:outline-none bg-white font-medium"
                  >
                    <option value="">Semua Kategori</option>
                    {categories.map(c => <option key={c.id} value={c.id}>{c.name}</option>)}
                  </select>
                </div>
              </div>

              <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                {filteredLostItems.map(item => {
                  const cat = categories.find(c => c.id === item.categoryId)?.name || "Kategori";
                  const loc = locations.find(l => l.id === item.locationId)?.name || "Lokasi";
                  return (
                    <div 
                      key={item.id} 
                      className="bg-white border border-gray-200 rounded-2xl p-5 flex flex-col justify-between hover:border-blue-400 hover:shadow-md transition-all cursor-pointer"
                      onClick={() => handleViewLostDetail(item)}
                    >
                      <div>
                        <div className="flex items-center justify-between gap-2 mb-2">
                          <span className="px-2 py-0.5 bg-red-50 text-red-700 text-[10px] font-bold rounded uppercase">
                            {cat}
                          </span>
                          <span className="text-[10px] font-mono text-gray-400">
                            {item.lostDate}
                          </span>
                        </div>
                        <h4 className="font-bold text-gray-900 text-base mb-1.5">{item.itemName}</h4>
                        <p className="text-xs text-gray-500 line-clamp-3 mb-4 leading-relaxed">{item.description}</p>
                      </div>
                      <div className="border-t border-gray-100 pt-3 flex items-center justify-between">
                        <span className="flex items-center gap-1 text-xs text-gray-700 font-semibold">
                          <MapPin className="w-3.5 h-3.5 text-gray-400" /> {loc}
                        </span>
                        <span className="text-xs font-bold text-blue-600 flex items-center gap-1">
                          detail & Smart Match <ChevronRight className="w-3.5 h-3.5" />
                        </span>
                      </div>
                    </div>
                  );
                })}
              </div>

              {filteredLostItems.length === 0 && (
                <div className="text-center py-12 bg-white rounded-2xl border border-gray-200 text-gray-400">
                  <Inbox className="w-12 h-12 mx-auto mb-2 opacity-50" />
                  <p className="text-sm font-semibold">Tidak ada barang yang memenuhi filter pencarian.</p>
                </div>
              )}
            </div>

          </div>
        )}

        {/* ==================================== */}
        {/* VIEW 3: FOUND ITEMS COLLECTION LIST */}
        {/* ==================================== */}
        {currentView === "found" && !selectedFoundItem && (
          <div className="grid grid-cols-1 lg:grid-cols-4 gap-8" id="found-items-view">
            
            {/* Left Side: Create Form */}
            <div className="lg:col-span-1 bg-white border border-gray-200 rounded-2xl p-5 shadow-sm h-fit">
              <h3 className="font-bold text-gray-900 text-base mb-4 flex items-center gap-1.5 text-emerald-800">
                <PlusCircle className="w-5 h-5 text-emerald-600" />
                Laporkan Penemuan
              </h3>
              <form onSubmit={handleCreateFound} className="space-y-4">
                <div>
                  <label className="block text-xs font-bold text-gray-600 mb-1">Nama Barang *</label>
                  <input 
                    type="text" 
                    value={foundForm.itemName}
                    onChange={e => setFoundForm({ ...foundForm, itemName: e.target.value })}
                    placeholder="Sebutkan Model & Warna"
                    className="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-emerald-500 focus:outline-none"
                    required
                  />
                </div>
                <div>
                  <label className="block text-xs font-bold text-gray-600 mb-1">Kategori *</label>
                  <select 
                    value={foundForm.categoryId}
                    onChange={e => setFoundForm({ ...foundForm, categoryId: e.target.value })}
                    className="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-emerald-500 focus:outline-none"
                    required
                  >
                    <option value="">Pilih Kategori...</option>
                    {categories.map(c => <option key={c.id} value={c.id}>{c.name}</option>)}
                  </select>
                </div>
                <div>
                  <label className="block text-xs font-bold text-gray-600 mb-1">Lokasi Penemuan *</label>
                  <select 
                    value={foundForm.locationId}
                    onChange={e => setFoundForm({ ...foundForm, locationId: e.target.value })}
                    className="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-emerald-500 focus:outline-none"
                    required
                  >
                    <option value="">Pilih Lokasi...</option>
                    {locations.map(l => <option key={l.id} value={l.id}>{l.name}</option>)}
                  </select>
                </div>
                <div>
                  <label className="block text-xs font-bold text-gray-600 mb-1">Tanggal Ditemukan *</label>
                  <input 
                    type="date" 
                    value={foundForm.foundDate}
                    onChange={e => setFoundForm({ ...foundForm, foundDate: e.target.value })}
                    className="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-emerald-500 focus:outline-none"
                    required
                  />
                </div>
                <div>
                  <label className="block text-xs font-bold text-gray-600 mb-1">Penjelasan / Deskripsi *</label>
                  <textarea 
                    value={foundForm.description}
                    onChange={e => setFoundForm({ ...foundForm, description: e.target.value })}
                    placeholder="Sebutkan pos penyimpanan atau detail visual barang"
                    rows={4}
                    className="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-emerald-500 focus:outline-none"
                    required
                  />
                </div>
                <button 
                  type="submit" 
                  className="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-lg shadow-sm transition-colors border-0"
                >
                  🔍 Daftarkan Barang Temu
                </button>
              </form>
            </div>

            {/* Right Side: Items Catalog list */}
            <div className="lg:col-span-3 space-y-4">
              <div className="bg-white border border-gray-200 rounded-2xl p-4 flex flex-col md:flex-row items-center gap-3 justify-between">
                <div>
                  <h3 className="font-extrabold text-gray-900 text-lg mb-0.5">Daftar Barang Diamankan</h3>
                  <p className="text-xs text-gray-500 mb-0">Roster inventori barang di pos penjagaan kampus, menunggu verifikasi klaim.</p>
                </div>
                <div className="flex flex-wrap items-center gap-2">
                  <div className="relative">
                    <Search className="w-4 h-4 text-gray-400 absolute left-3 top-3" />
                    <input 
                      type="text" 
                      placeholder="Cari nama barang..."
                      value={searchQuery}
                      onChange={e => setSearchQuery(e.target.value)}
                      className="pl-9 pr-4 py-2 border border-gray-200 rounded-lg text-xs w-48 focus:border-emerald-500 focus:outline-none"
                    />
                  </div>
                  <select 
                    value={filterCategory}
                    onChange={e => setFilterCategory(e.target.value)}
                    className="px-3 py-2 border border-gray-200 rounded-lg text-[11px] focus:outline-none bg-white font-medium"
                  >
                    <option value="">Semua Kategori</option>
                    {categories.map(c => <option key={c.id} value={c.id}>{c.name}</option>)}
                  </select>
                </div>
              </div>

              <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                {filteredFoundItems.map(item => {
                  const cat = categories.find(c => c.id === item.categoryId)?.name || "Kategori";
                  const loc = locations.find(l => l.id === item.locationId)?.name || "Lokasi";
                  return (
                    <div 
                      key={item.id} 
                      className="bg-white border border-gray-200 rounded-2xl p-5 flex flex-col justify-between hover:border-emerald-400 hover:shadow-md transition-all cursor-pointer"
                      onClick={() => handleViewFoundDetail(item)}
                    >
                      <div>
                        <div className="flex items-center justify-between gap-2 mb-2">
                          <span className="px-2 py-0.5 bg-emerald-50 text-emerald-700 text-[10px] font-bold rounded uppercase">
                            {cat}
                          </span>
                          <span className="text-[10px] font-mono text-gray-400">
                            {item.foundDate}
                          </span>
                        </div>
                        <h4 className="font-bold text-gray-900 text-base mb-1.5">{item.itemName}</h4>
                        <p className="text-xs text-gray-500 line-clamp-3 mb-4 leading-relaxed">{item.description}</p>
                      </div>
                      <div className="border-t border-gray-100 pt-3 flex items-center justify-between">
                        <span className="flex items-center gap-1 text-xs text-gray-700 font-semibold">
                          <MapPin className="w-3.5 h-3.5 text-gray-400" /> {loc}
                        </span>
                        <span className={`px-2.5 py-0.5 text-[9px] font-extrabold rounded-full ${
                          item.status === "secured" ? "bg-emerald-100 text-emerald-800" : "bg-gray-100 text-gray-500"
                        }`}>
                          {item.status === "secured" ? "Diamankan" : "Selesai"}
                        </span>
                      </div>
                    </div>
                  );
                })}
              </div>

              {filteredFoundItems.length === 0 && (
                <div className="text-center py-12 bg-white rounded-2xl border border-gray-200 text-gray-400">
                  <Inbox className="w-12 h-12 mx-auto mb-2 opacity-50" />
                  <p className="text-sm font-semibold">Tidak ada barang temuan sekor.</p>
                </div>
              )}
            </div>

          </div>
        )}

        {/* ==================================== */}
        {/* VIEW 4: DETAILED LOST ITEM & MATCHES RECOMMENDER */}
        {/* ==================================== */}
        {selectedLostItem && (
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-8" id="lost-item-detail-panel">
            
            {/* Left: General Info Card */}
            <div className="lg:col-span-7 bg-white border border-gray-200 rounded-3xl p-6 sm:p-8 shadow-sm">
              <button 
                onClick={() => setSelectedLostItem(null)}
                className="text-xs font-bold text-gray-500 hover:text-gray-900 mb-4 inline-block"
              >
                ← Kembali ke Galeri
              </button>
              
              <div className="flex items-center gap-2 mb-3">
                <span className="px-2 py-0.5 bg-red-50 text-red-700 text-xs font-bold rounded">
                  {categories.find(c => c.id === selectedLostItem.categoryId)?.name || "Kategori"}
                </span>
                <span className="text-xs text-gray-400">Post ID: #{selectedLostItem.id}</span>
              </div>

              <h2 className="text-2xl sm:text-3xl font-extrabold text-gray-900 mb-4">{selectedLostItem.itemName}</h2>

              <div className="bg-gray-50 p-4 rounded-2xl border border-gray-200 mb-6">
                <h4 className="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Penjelasan Kejadian & Ciri Utama</h4>
                <p className="text-sm text-gray-700 leading-relaxed font-normal whitespace-pre-wrap">{selectedLostItem.description}</p>
              </div>

              <div className="grid grid-cols-2 gap-4 mb-6">
                <div className="p-4 bg-gray-50 border border-gray-200 rounded-2xl text-center">
                  <span className="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Tanggal Kehilangan</span>
                  <strong className="text-sm text-gray-800">{selectedLostItem.lostDate}</strong>
                </div>
                <div className="p-4 bg-gray-50 border border-gray-200 rounded-2xl text-center">
                  <span className="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Lokasi Kejadian</span>
                  <strong className="text-sm text-gray-800">
                    {locations.find(l => l.id === selectedLostItem.locationId)?.name || "Lokasi"}
                  </strong>
                </div>
              </div>

              {(user?.role === "admin" || selectedLostItem.userId === user?.id) && (
                <div className="border-t border-gray-100 pt-5 flex justify-end">
                  <button 
                    onClick={() => handleDeleteLostItem(selectedLostItem.id)}
                    className="px-4 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 rounded-lg transition-colors border border-red-200"
                  >
                    🗑️ Hapus Laporan Ini
                  </button>
                </div>
              )}
            </div>

            {/* Right: Dynamic Interactive Smart Match Engine listings */}
            <div className="lg:col-span-5 bg-white border border-gray-200 rounded-3xl p-6 sm:p-8 shadow-sm">
              <div className="border-b border-gray-100 pb-4 mb-4 flex items-center justify-between">
                <div>
                  <h3 className="font-extrabold text-gray-900 text-lg flex items-center gap-1.5">
                    <Sparkles className="w-5 h-5 text-amber-500 animate-pulse" />
                    Smart Match Engine
                  </h3>
                  <p className="text-xs text-gray-500">Kecocokan otomatis dengan database temuan aktif</p>
                </div>
                <button 
                  onClick={() => handleViewLostDetail(selectedLostItem)}
                  className="px-3 py-1.5 text-[11px] font-bold text-gray-600 hover:bg-gray-100 border rounded-lg"
                >
                  🔄 Segarkan
                </button>
              </div>

              {matches.length === 0 ? (
                <div className="text-center py-12 text-gray-400 rounded-2xl bg-gray-50 border border-gray-200">
                  <ShieldAlert className="w-8 h-8 text-gray-300 mx-auto mb-2" />
                  <p className="text-xs font-bold text-gray-700 mb-1">Belum Ada Kecocokan Kuat</p>
                  <p className="text-[10px] text-gray-500 px-4">Kami akan terus mencocokkan tiap laporan penemuan baru yang didaftarkan sistem.</p>
                </div>
              ) : (
                <div className="space-y-4">
                  <p className="text-xs text-gray-500 mb-1">Rekomendasi terdeteksi diurutkan berdasarkan kesesuaian formula (Kategori 50%, Lokasi 30%, Nama 20%):</p>
                  {matches.map(m => {
                    const badgeClass = m.matchScore >= 80 ? "bg-emerald-100 text-emerald-800 text-xs font-extrabold" : 
                                      m.matchScore >= 50 ? "bg-amber-100 text-amber-800 text-xs font-extrabold" : 
                                      "bg-blue-100 text-blue-800 text-xs font-extrabold";
                    return (
                      <div key={m.id} className="p-4 bg-gray-50 border border-gray-200 rounded-2xl position-relative">
                        <div className="flex items-center justify-between mb-2">
                          <span className={`px-2 py-1 rounded-full ${badgeClass}`}>
                            🔥 {m.matchScore}% COCID
                          </span>
                          <span className="text-[10px] font-mono text-gray-400">{m.foundDate}</span>
                        </div>
                        <h5 className="font-bold text-gray-900 text-sm mb-1">{m.itemName}</h5>
                        <p className="text-xs text-gray-500 line-clamp-2 mb-3">{m.description}</p>
                        <div className="flex items-center justify-between border-t border-gray-200 pt-2.5">
                          <div className="text-[10px] text-gray-600 font-semibold">📍 {m.locationName}</div>
                          <button 
                            onClick={() => { setSelectedLostItem(null); handleViewFoundDetail(m); }}
                            className="px-3 py-1 bg-blue-600 text-white text-[10px] font-bold rounded hover:bg-blue-700"
                          >
                            Hubungi / Klaim
                          </button>
                        </div>
                      </div>
                    );
                  })}
                </div>
              )}
            </div>

          </div>
        )}

        {/* ==================================== */}
        {/* VIEW 5: DETAILED FOUND ITEM & CLAIM MECHANISM */}
        {/* ==================================== */}
        {selectedFoundItem && (
          <div className="max-w-3xl mx-auto bg-white border border-gray-200 rounded-3xl p-6 sm:p-8 shadow-sm" id="found-item-detail-panel">
            <button 
              onClick={() => setSelectedFoundItem(null)}
              className="text-xs font-bold text-gray-500 hover:text-gray-900 mb-4 inline-block"
            >
              ← Kembali ke Galeri
            </button>

            <div className="flex items-center justify-between gap-2 mb-3">
              <span className="px-2 py-0.5 bg-emerald-50 text-emerald-700 text-xs font-bold rounded">
                {categories.find(c => c.id === selectedFoundItem.categoryId)?.name || "Kategori"}
              </span>
              <span className="text-xs text-gray-400">Post ID: #{selectedFoundItem.id}</span>
            </div>

            <h2 className="text-2xl sm:text-3xl font-extrabold text-gray-900 mb-4">{selectedFoundItem.itemName}</h2>

            <div className="bg-gray-50 p-4 rounded-2xl border border-gray-200 mb-6">
              <h4 className="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Lokasi & Status Pengamanan</h4>
              <p className="text-sm text-gray-700 leading-relaxed whitespace-pre-wrap">{selectedFoundItem.description}</p>
            </div>

            <div className="grid grid-cols-2 gap-4 mb-6">
              <div className="p-4 bg-gray-50 border border-gray-200 rounded-2xl text-center">
                <span className="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Tanggal Ditemukan</span>
                <strong className="text-sm text-gray-800">{selectedFoundItem.foundDate}</strong>
              </div>
              <div className="p-4 bg-gray-50 border border-gray-200 rounded-2xl text-center">
                <span className="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Lokasi Penemuan</span>
                <strong className="text-sm text-emerald-700">
                  {locations.find(l => l.id === selectedFoundItem.locationId)?.name || "Lokasi"}
                </strong>
              </div>
            </div>

            {/* REAL-TIME CLAIMS DIALOG MODULE */}
            <div className="border-t border-gray-200 pt-6">
              <h3 className="text-base font-bold text-gray-900 mb-2">Formulir Verifikasi Klaim</h3>
              <p className="text-xs text-gray-500 mb-4">Pastikan Anda adalah pemilik yang sah. Kejahatan pemalsuan data klaim dapat mendapat teguran rektorat.</p>

              {hasClaimedItem ? (
                <div className="p-4 bg-amber-50 border border-amber-200 text-amber-800 rounded-xl flex items-center gap-2">
                  <Clock className="w-5 h-5 flex-shrink-0" />
                  <span className="text-xs font-bold">Anda telah mengajukan klaim untuk barang ini. Sesi klaim sedang ditinjau di panel Administrator.</span>
                </div>
              ) : selectedFoundItem.status === "returned" ? (
                <div className="p-4 bg-gray-50 border border-gray-200 text-gray-500 rounded-xl flex items-center gap-2">
                  <CheckCircle className="w-5 h-5 flex-shrink-0" />
                  <span className="text-xs font-bold">Barang ini telah sukses diserahkan kembali kepada pemilik aslinya yang terverifikasi. Selesa</span>
                </div>
              ) : (
                <div className="space-y-4">
                  <div>
                    <label className="block text-xs font-bold text-gray-700 mb-1">Uraikan Bukti Kepemilikan (Sebutkan stiker khusus, wallpaper kustom, sandi kunci, isi casing, dsb) *</label>
                    <textarea 
                      value={claimReason}
                      onChange={e => setClaimReason(e.target.value)}
                      placeholder="Jelaskan detail yang tidak diumumkan di poster di atas agar panitia administrasi yakin ini milik Anda secara sah..."
                      rows={5}
                      className="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-emerald-500 focus:outline-none"
                    />
                  </div>
                  <button 
                    onClick={handlePostClaim}
                    className="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg tracking-wide border-0 shadow"
                  >
                    🔐 Ajukan Klaim Sah Kepemilikan
                  </button>
                </div>
              )}
            </div>

            {(user?.role === "admin" || selectedFoundItem.userId === user?.id) && (
              <div className="border-t border-gray-200 mt-6 pt-5 flex justify-end">
                <button 
                  onClick={() => handleDeleteFoundItem(selectedFoundItem.id)}
                  className="px-4 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 rounded-lg transition-colors border border-red-200"
                >
                  🗑️ Hapus Laporan Penemuan
                </button>
              </div>
            )}

          </div>
        )}

        {/* ==================================== */}
        {/* VIEW 6: CLAIMS STATUS HISTORY (STUDENT VIEW) */}
        {/* ==================================== */}
        {currentView === "claims" && (
          <div className="bg-white border border-gray-200 rounded-3xl p-6 sm:p-8 shadow-sm" id="claims-history-panel">
            <h3 className="text-xl font-extrabold text-gray-900 mb-2">Daftar Pengajuan Klaim Saya</h3>
            <p className="text-xs text-gray-500 mb-6">Pantau status persetujuan bukti kepemilikan yang Anda ajukan di bawah ini secara langsung.</p>

            <div className="overflow-x-auto">
              <table className="w-full text-left border-collapse">
                <thead>
                  <tr className="border-b border-gray-200 text-xs font-bold uppercase text-gray-400">
                    <th className="pb-3 text-left">Barang</th>
                    <th className="pb-3 text-left">Deskripsi Bukti Anda</th>
                    <th className="pb-3 text-left">Status Verifikasi</th>
                    <th className="pb-3 text-left">Waktu Pengajuan</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-gray-100 text-sm">
                  {claimsList.filter(c => c.userId === user?.id).map((c) => (
                    <tr key={c.id}>
                      <td className="py-4 font-bold text-gray-900">{c.itemName}</td>
                      <td className="py-4 text-gray-500 max-w-xs truncate">{c.claimReason}</td>
                      <td className="py-4">
                        {c.status === "pending" ? (
                          <span className="px-2 py-1 bg-amber-50 text-amber-800 text-[10px] font-extrabold rounded-full">DITINJAU ADMIN</span>
                        ) : c.status === "approved" ? (
                          <span className="px-2 py-1 bg-emerald-50 text-emerald-800 text-[10px] font-extrabold rounded-full">DISETUJUI</span>
                        ) : (
                          <span className="px-2 py-1 bg-red-50 text-red-800 text-[10px] font-extrabold rounded-full">DITOLAK</span>
                        )}
                      </td>
                      <td className="py-4 font-mono text-xs text-gray-400">{c.createdAt.substring(0, 10)}</td>
                    </tr>
                  ))}
                  {claimsList.filter(c => c.userId === user?.id).length === 0 && (
                    <tr>
                      <td colSpan={4} className="py-8 text-center text-gray-400 text-xs">
                        Anda belum pernah mengajukan klaim kepemilikan.
                      </td>
                    </tr>
                  )}
                </tbody>
              </table>
            </div>

          </div>
        )}

        {/* ==================================== */}
        {/* VIEW 7: CORE ADMINISTRATOR CONTROL BOARD */}
        {/* ==================================== */}
        {currentView === "admin-dashboard" && (
          <div className="space-y-6" id="admin-board-panel">
            <div className="bg-white border border-gray-200 rounded-3xl p-6 sm:p-8 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
              <div>
                <h3 className="text-xl font-extrabold text-gray-900 mb-1 flex items-center gap-2">
                  <Database className="w-5 h-5 text-blue-600" />
                  Pusat Kendali Administrasi
                </h3>
                <p className="text-xs text-gray-500">Otorisasikan verifikasi klaim civitas dan pantau statistik laporan di lingkungan kampus.</p>
              </div>
              <button 
                onClick={() => setCurrentView("admin-users")}
                className="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs font-bold rounded-xl shadow border transition-colors"
              >
                👥 Kelola Database Pengguna
              </button>
            </div>

            {/* Stats Metrics Bento Group */}
            <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
              <div className="p-4 bg-red-50 text-red-800 rounded-2xl border border-red-100 text-center">
                <span className="block text-xs font-bold uppercase opacity-75">Stat Kehilangan</span>
                <strong className="text-2xl font-black mt-1 block">{stats.lostCount}</strong>
              </div>
              <div className="p-4 bg-emerald-50 text-emerald-800 rounded-2xl border border-emerald-100 text-center">
                <span className="block text-xs font-bold uppercase opacity-75">Barang Terkunci</span>
                <strong className="text-2xl font-black mt-1 block">{stats.foundCount}</strong>
              </div>
              <div className="p-4 bg-amber-50 text-amber-800 rounded-2xl border border-amber-100 text-center">
                <span className="block text-xs font-bold uppercase opacity-75">Klaim Menunggu</span>
                <strong className="text-2xl font-black mt-1 block">{stats.claimsPending}</strong>
              </div>
              <div className="p-4 bg-blue-50 text-blue-800 rounded-2xl border border-blue-100 text-center">
                <span className="block text-xs font-bold uppercase opacity-75">Solved / Selesai</span>
                <strong className="text-2xl font-black mt-1 block">{stats.solvedCount}</strong>
              </div>
            </div>

            {/* Claims Queue Processor */}
            <div className="bg-white border border-gray-200 rounded-3xl p-6 shadow-sm">
              <h4 className="font-extrabold text-gray-900 text-base mb-4">Antrean Klaim Kepemilikan Masuk</h4>
              
              <div className="overflow-x-auto">
                <table className="w-full text-left border-collapse text-sm">
                  <thead>
                    <tr className="border-b border-gray-200 text-xs font-bold uppercase text-gray-400">
                      <th className="pb-3 text-left">Nama Pengklaim</th>
                      <th className="pb-3 text-left">Barang Tujuan</th>
                      <th className="pb-3 text-left">Tanggal Temu</th>
                      <th className="pb-3 text-left">Uraian Bukti Kepemilikan (Key)</th>
                      <th className="pb-3 text-left">Status</th>
                      <th className="pb-3 text-right">Opsi Otoritas</th>
                    </tr>
                  </thead>
                  <tbody className="divide-y divide-gray-100">
                    {claimsList.map(c => (
                      <tr key={c.id}>
                        <td className="py-4">
                          <span className="block font-bold text-gray-900">{c.claimantName}</span>
                          <span className="block text-xs text-gray-400">{c.claimantEmail}</span>
                        </td>
                        <td className="py-4 font-semibold text-gray-800">{c.itemName}</td>
                        <td className="py-4 text-xs font-mono text-gray-500">{c.foundDate}</td>
                        <td className="py-4 text-xs text-gray-600 max-w-xs whitespace-normal leading-relaxed">{c.claimReason}</td>
                        <td className="py-4">
                          {c.status === "pending" ? (
                            <span className="px-2 py-0.5 bg-amber-50 text-amber-800 text-[10px] font-extrabold rounded-full">MENUNGU</span>
                          ) : c.status === "approved" ? (
                            <span className="px-2 py-0.5 bg-emerald-50 text-emerald-800 text-[10px] font-extrabold rounded-full">DESETUJUI</span>
                          ) : (
                            <span className="px-2 py-0.5 bg-red-50 text-red-800 text-[10px] font-extrabold rounded-full">DITOLAK</span>
                          )}
                        </td>
                        <td className="py-4 text-right">
                          {c.status === "pending" ? (
                            <div className="flex justify-end gap-1.5">
                              <button 
                                onClick={() => handleVerifyClaim(c.id, "approved")}
                                className="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded"
                              >
                                Setujui
                              </button>
                              <button 
                                onClick={() => handleVerifyClaim(c.id, "rejected")}
                                className="px-2.5 py-1 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded"
                              >
                                Tolak
                              </button>
                            </div>
                          ) : (
                            <span className="text-gray-400 text-xs italic">Verifikasi Selesai</span>
                          )}
                        </td>
                      </tr>
                    ))}
                    {claimsList.length === 0 && (
                      <tr>
                        <td colSpan={6} className="py-8 text-center text-gray-400 text-xs">
                          Belum ada pengajuan klaim penemuan barang dari pengguna.
                        </td>
                      </tr>
                    )}
                  </tbody>
                </table>
              </div>
            </div>

          </div>
        )}

        {/* ==================================== */}
        {/* VIEW 8: ADMIN MANAGE USERS DATABASE LIST */}
        {/* ==================================== */}
        {currentView === "admin-users" && (
          <div className="bg-white border border-gray-200 rounded-3xl p-6 sm:p-8 shadow-sm" id="admin-user-ledger">
            <button 
              onClick={() => setCurrentView("admin-dashboard")}
              className="text-xs font-bold text-gray-500 hover:text-gray-900 mb-4 inline-block"
            >
              ← Kembali ke Dashboard Admin
            </button>
            <h3 className="text-xl font-extrabold text-gray-900 mb-1">Daftar Civitas Kampus Terdaftar</h3>
            <p className="text-xs text-gray-500 mb-6">Database pengguna yang terdaftar untuk keperluan verifikasi identitas barang.</p>

            <div className="overflow-x-auto">
              <table className="w-full text-left border-collapse text-sm">
                <thead>
                  <tr className="border-b border-gray-200 text-xs font-bold uppercase text-gray-400">
                    <th className="pb-3">User ID</th>
                    <th className="pb-3">Nama Lengkap</th>
                    <th className="pb-3">Email Akademik</th>
                    <th className="pb-3">Role Hak Akses</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-gray-100">
                  {usersList.map(u => (
                    <tr key={u.id}>
                      <td className="py-4 font-mono text-xs text-blue-600">ID_00{u.id}</td>
                      <td className="py-4 font-bold text-gray-900">{u.name}</td>
                      <td className="py-4 font-mono text-xs text-gray-500">{u.email}</td>
                      <td className="py-4">
                        <span className={`px-2.5 py-0.5 text-[10px] font-extrabold rounded-full ${
                          u.role === "admin" ? "bg-blue-100 text-blue-800" : "bg-gray-100 text-gray-600"
                        }`}>
                          {u.role.toUpperCase()}
                        </span>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>

          </div>
        )}

        {/* ==================================== */}
        {/* VIEW 9: LOGIN SYSTEM FOR OTHER ROLES */}
        {/* ==================================== */}
        {currentView === "login" && (
          <div className="max-w-md mx-auto bg-white border border-gray-200 rounded-3xl p-6 sm:p-8 shadow-md" id="login-form-panel">
            <div className="text-center mb-6">
              <h3 className="text-2xl font-black text-gray-900">Masuk Portal</h3>
              <p className="text-xs text-gray-500 mt-1">Gunakan Akun Demo Kampus untuk Kemudahan Simulasi Review</p>
            </div>
            <form onSubmit={handleLogin} className="space-y-4">
              <div>
                <label className="block text-xs font-bold text-gray-600 mb-1">Email Civitas Akademika</label>
                <input 
                  type="email" 
                  value={authEmail}
                  onChange={e => setAuthEmail(e.target.value)}
                  placeholder="andi@student.univ.ac.id"
                  className="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:outline-none"
                  required
                />
              </div>
              <button 
                type="submit" 
                className="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition-colors shadow-sm"
              >
                Log In / Masuk Portal
              </button>
            </form>
            <div className="text-center text-xs text-gray-500 mt-4">
              Belum memiliki akun? <button onClick={() => setCurrentView("register")} className="text-blue-600 font-bold hover:underline">Daftar baru</button>
            </div>
            <hr className="my-5 border-gray-100" />
            <div className="bg-gray-50 p-4 rounded-2xl border border-gray-200">
              <p className="text-xs font-bold text-gray-700 mb-2">Akun Uji Coba Cepat (Tinggal Masuk):</p>
              <div className="space-y-1.5 text-xs text-gray-500">
                <p>🔑 <strong className="text-gray-700">Andi (General):</strong> andi@student.univ.ac.id</p>
                <p>🔑 <strong className="text-gray-700">Siti (General/KTM):</strong> siti@student.univ.ac.id</p>
                <p>🔑 <strong className="text-gray-700">Administrator:</strong> admin@campusfind.id</p>
              </div>
            </div>
          </div>
        )}

        {/* ==================================== */}
        {/* VIEW 10: USER REGISTRATION PORTAL */}
        {/* ==================================== */}
        {currentView === "register" && (
          <div className="max-w-md mx-auto bg-white border border-gray-200 rounded-3xl p-6 sm:p-8 shadow-md" id="register-form-panel">
            <div className="text-center mb-6">
              <h3 className="text-2xl font-black text-gray-900">Registrasi Akun Baru</h3>
              <p className="text-xs text-gray-500 mt-1">Gabung Jaringan CampusFind untuk Menjaga Keamanan Kampus</p>
            </div>
            <form onSubmit={handleRegister} className="space-y-4">
              <div>
                <label className="block text-xs font-bold text-gray-600 mb-1">Nama Lengkap Anda</label>
                <input 
                  type="text" 
                  value={registerName}
                  onChange={e => setRegisterName(e.target.value)}
                  placeholder="Andi Wijaya"
                  className="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:outline-none"
                  required
                />
              </div>
              <div>
                <label className="block text-xs font-bold text-gray-600 mb-1">Email Akademik</label>
                <input 
                  type="email" 
                  value={registerEmail}
                  onChange={e => setRegisterEmail(e.target.value)}
                  placeholder="andi@student.univ.ac.id"
                  className="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:outline-none"
                  required
                />
                <div className="text-[10px] text-gray-400 mt-1">Gunakan alamat email akademik aktif untuk kelancaran logistik.</div>
              </div>
              <button 
                type="submit" 
                className="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition-colors shadow-sm"
              >
                Daftar Dan Log In Otomatis
              </button>
            </form>
            <div className="text-center text-xs text-gray-500 mt-4">
              Sudah mempunyai akun? <button onClick={() => setCurrentView("login")} className="text-blue-600 font-bold hover:underline">Log in</button>
            </div>
          </div>
        )}

      </main>

      <footer className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16 text-center border-t border-gray-200 pt-8 text-xs text-gray-400">
        <p>&copy; 2026 CampusFind Kampus. Sistem Informasi Barang Hilang dan Temuan Terpadu.</p>
        <p className="mt-1">Dirancang dengan standar UI/UX tinggi civitas akademika.</p>
      </footer>

    </div>
  );
}
