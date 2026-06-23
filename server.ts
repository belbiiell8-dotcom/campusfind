import express from "express";
import path from "path";
import { createServer as createViteServer } from "vite";

// Setup types for database structures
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
}

// IN-MEMORY PERSISTED SEED DATA TO POWER THE LIVE EMBEDDED DEMO
const users: User[] = [
  { id: 1, name: "Admin CampusFind", email: "admin@campusfind.id", role: "admin" },
  { id: 2, name: "Andi Wijaya", email: "andi@student.univ.ac.id", role: "user" },
  { id: 3, name: "Siti Rahma", email: "siti@student.univ.ac.id", role: "user" },
  { id: 4, name: "Budi Santoso", email: "budi@student.univ.ac.id", role: "user" }
];

const categories: Category[] = [
  { id: 1, name: "Elektronik" },
  { id: 2, name: "Dokumen & Kartu" },
  { id: 3, name: "Aksesoris & Pakaian" },
  { id: 4, name: "Alat Tulis & Buku" }
];

const locations: Location[] = [
  { id: 1, name: "Perpustakaan Pusat" },
  { id: 2, name: "Gedung Rektorat" },
  { id: 3, name: "Kantin Utama" },
  { id: 4, name: "Masjid Kampus" }
];

const lostItems: LostItem[] = [
  {
    id: 1,
    userId: 2,
    categoryId: 1,
    locationId: 1,
    itemName: "iPhone 13 Pro Biru",
    description: "Belakang casing bergambar kucing hitam, retak halus di sudut kanan atas.",
    lostDate: "2026-06-20",
    status: "lost"
  },
  {
    id: 2,
    userId: 3,
    categoryId: 2,
    locationId: 3,
    itemName: "KTM atas nama Siti Rahma",
    description: "Kartu Tanda Mahasiswa Universitas Gadjah Mada dengan NIM 21/47890/TK/52999.",
    lostDate: "2026-06-21",
    status: "lost"
  },
  {
    id: 3,
    userId: 4,
    categoryId: 3,
    locationId: 4,
    itemName: "Jaket Bomber Hitam Erigo",
    description: "Size XL, saku kanan berisi kunci motor honda bertuliskan One Heart.",
    lostDate: "2026-06-22",
    status: "lost"
  },
  {
    id: 4,
    userId: 2,
    categoryId: 4,
    locationId: 1,
    itemName: "Buku Catatan Pemrograman Web",
    description: "Buku tulis binder A5 cover kulit cokelat, berisi catatan javascript dan PHP.",
    lostDate: "2026-06-18",
    status: "lost"
  }
];

const foundItems: FoundItem[] = [
  {
    id: 1,
    userId: 4,
    categoryId: 1,
    locationId: 1,
    itemName: "iPhone 13 Biru",
    description: "Ditemukan di meja belajar kubikel lantai 2 perpustakaan dekat lift. Menggunakan casing kucing.",
    foundDate: "2026-06-21",
    status: "secured"
  },
  {
    id: 2,
    userId: 2,
    categoryId: 2,
    locationId: 3,
    itemName: "KTM Siti Rahma",
    description: "KTM UGM tertinggal di stand bakso kantin utama jurusan mesin.",
    foundDate: "2026-06-22",
    status: "secured"
  },
  {
    id: 3,
    userId: 3,
    categoryId: 3,
    locationId: 2,
    itemName: "Kunci Motor Honda One Heart",
    description: "Ditemukan tergeletak di koridor gedung rektorat sayap timur dekat ATM.",
    foundDate: "2026-06-22",
    status: "secured"
  },
  {
    id: 4,
    userId: 3,
    categoryId: 1,
    locationId: 4,
    itemName: "Laptop Lenovo ThinkPad",
    description: "Laptop hitam ThinkPad L13, charger tertempel, stiker github di cover depan.",
    foundDate: "2026-06-19",
    status: "secured"
  }
];

const claims: Claim[] = [
  {
    id: 1,
    userId: 3,
    foundItemId: 2,
    claimReason: "KTM tersebut adalah milik saya pribadi, NIM dan fotonya sesuai dengan profil UGM saya.",
    status: "pending",
    createdAt: "2026-06-23T03:40:00Z"
  }
];

// SMART MATCH ALGORITHMIC COINCIDENCE SIMILATOR
// Compares Category (50%), Location (30%), Name Overlap (20%)
function calculateSimilarity(lostItem: LostItem, foundItem: FoundItem): number {
  let score = 0;

  // 1. Category Matching (50%)
  if (lostItem.categoryId === foundItem.categoryId) {
    score += 50;
  }

  // 2. Location Matching (30%)
  if (lostItem.locationId === foundItem.locationId) {
    score += 30;
  }

  // 3. Name similarity string score (20%)
  const n1 = lostItem.itemName.toLowerCase().replace(/\s+/g, "");
  const n2 = foundItem.itemName.toLowerCase().replace(/\s+/g, "");
  
  // Calculate common character overlap or keyword overlap
  let matchCount = 0;
  const keywords1 = lostItem.itemName.toLowerCase().split(/\s+/);
  const keywords2 = foundItem.itemName.toLowerCase().split(/\s+/);
  
  keywords1.forEach(kw => {
    if (kw.length > 2 && keywords2.some(kw2 => kw2.includes(kw) || kw.includes(kw2))) {
      matchCount++;
    }
  });

  const overlapScore = Math.min((matchCount / Math.max(keywords1.length, 1)) * 20, 20);
  score += overlapScore;

  return Math.round(score * 100) / 100;
}

async function startServer() {
  const app = express();
  const PORT = 3000;

  app.use(express.json());

  // API ROUTINGS FOR INTERACTIVE PREVIEW
  // Authenticate / Login
  app.post("/api/auth/login", (req, res) => {
    const { email } = req.body;
    const user = users.find(u => u.email.toLowerCase() === email.toLowerCase());
    if (user) {
      res.json({ success: true, user });
    } else {
      res.status(401).json({ success: false, message: "Kombinasi email tidak terdaftar. Masukkan email demo!" });
    }
  });

  // Register
  app.post("/api/auth/register", (req, res) => {
    const { name, email } = req.body;
    const exists = users.find(u => u.email.toLowerCase() === email.toLowerCase());
    if (exists) {
      return res.status(400).json({ success: false, message: "Email sudah digunakan." });
    }
    const newUser: User = {
      id: users.length + 1,
      name,
      email,
      role: "user"
    };
    users.push(newUser);
    res.json({ success: true, user: newUser });
  });

  // Categories & Locations dropdown feeds
  app.get("/api/meta", (req, res) => {
    res.json({ categories, locations });
  });

  // Get active system stats bento
  app.get("/api/stats", (req, res) => {
    res.json({
      lostCount: lostItems.filter(i => i.status === "lost").length,
      foundCount: foundItems.filter(i => i.status === "secured").length,
      solvedCount: claims.filter(c => c.status === "approved").length,
      usersCount: users.length,
      claimsPending: claims.filter(c => c.status === "pending").length
    });
  });

  // CRUD Lost Items
  app.get("/api/lost-items", (req, res) => {
    res.json({ items: lostItems });
  });

  app.post("/api/lost-items", (req, res) => {
    const { userId, categoryId, locationId, itemName, description, lostDate, imageUrl } = req.body;
    const newItem: LostItem = {
      id: lostItems.length + 1,
      userId: Number(userId),
      categoryId: Number(categoryId),
      locationId: Number(locationId),
      itemName,
      description,
      lostDate,
      status: "lost",
      imageUrl
    };
    lostItems.push(newItem);
    res.json({ success: true, item: newItem });
  });

  app.delete("/api/lost-items/:id", (req, res) => {
    const id = Number(req.params.id);
    const index = lostItems.findIndex(i => i.id === id);
    if (index !== -1) {
      lostItems.splice(index, 1);
      res.json({ success: true });
    } else {
      res.status(404).json({ success: false, message: "Laporan tidak ditemukan." });
    }
  });

  // SMART MATCH RESULTS RETRIEVER FOR LOST ITEM
  app.get("/api/lost-items/:id/recommendations", (req, res) => {
    const lostId = Number(req.params.id);
    const lostItem = lostItems.find(i => i.id === lostId);
    if (!lostItem) {
      return res.status(404).json({ success: false, message: "Laporan tidak ditemukan" });
    }

    // Map each secured found item to calculate similarity score
    const recommendations = foundItems
      .filter(fi => fi.status === "secured")
      .map(fi => {
        const score = calculateSimilarity(lostItem, fi);
        return {
          ...fi,
          matchScore: score,
          categoryName: categories.find(c => c.id === fi.categoryId)?.name || "Kategori",
          locationName: locations.find(l => l.id === fi.locationId)?.name || "Lokasi"
        };
      })
      .filter(rec => rec.matchScore >= 30.0) // Minimum threshold 30%
      .sort((a, b) => b.matchScore - a.matchScore);

    res.json({ success: true, recommendations });
  });

  // CRUD Found Items
  app.get("/api/found-items", (req, res) => {
    res.json({ items: foundItems });
  });

  app.post("/api/found-items", (req, res) => {
    const { userId, categoryId, locationId, itemName, description, foundDate, imageUrl } = req.body;
    const newItem: FoundItem = {
      id: foundItems.length + 1,
      userId: Number(userId),
      categoryId: Number(categoryId),
      locationId: Number(locationId),
      itemName,
      description,
      foundDate,
      status: "secured",
      imageUrl
    };
    foundItems.push(newItem);
    res.json({ success: true, item: newItem });
  });

  app.delete("/api/found-items/:id", (req, res) => {
    const id = Number(req.params.id);
    const index = foundItems.findIndex(i => i.id === id);
    if (index !== -1) {
      foundItems.splice(index, 1);
      res.json({ success: true });
    } else {
      res.status(404).json({ success: false, message: "Laporan tidak ditemukan." });
    }
  });

  // Claims
  app.get("/api/claims", (req, res) => {
    // Map with additional context details
    const mappedClaims = claims.map(c => {
      const claimant = users.find(u => u.id === c.userId);
      const item = foundItems.find(f => f.id === c.foundItemId);
      return {
        ...c,
        claimantName: claimant?.name || "Civitas",
        claimantEmail: claimant?.email || "",
        itemName: item?.itemName || "Barang Menarik",
        foundDate: item?.foundDate || "",
        itemStatus: item?.status || "secured"
      };
    });
    res.json({ claims: mappedClaims });
  });

  app.post("/api/claims", (req, res) => {
    const { userId, foundItemId, claimReason } = req.body;
    const newItem: Claim = {
      id: claims.length + 1,
      userId: Number(userId),
      foundItemId: Number(foundItemId),
      claimReason,
      status: "pending",
      createdAt: new Date().toISOString()
    };
    claims.push(newItem);
    res.json({ success: true, claim: newItem });
  });

  app.post("/api/claims/:id/verify", (req, res) => {
    const id = Number(req.params.id);
    const { status } = req.body; // 'approved' or 'rejected'
    const claim = claims.find(c => c.id === id);
    if (!claim) {
      return res.status(404).json({ success: false, message: "Klaim tidak ditemukan" });
    }

    claim.status = status;

    if (status === "approved") {
      // Find related foundItem and change state to returned
      const fi = foundItems.find(f => f.id === claim.foundItemId);
      if (fi) {
        fi.status = "returned";
      }

      // Automatically reject outer pending claims on the same item!
      claims.forEach(c => {
        if (c.foundItemId === claim.foundItemId && c.id !== claim.id && c.status === "pending") {
          c.status = "rejected";
        }
      });
    }

    res.json({ success: true });
  });

  // Admin users list endpoint
  app.get("/api/admin/users", (req, res) => {
    res.json({ users });
  });

  // Vite development environment routing
  if (process.env.NODE_ENV !== "production") {
    const vite = await createViteServer({
      server: { middlewareMode: true },
      appType: "spa",
    });
    app.use(vite.middlewares);
  } else {
    const distPath = path.join(process.cwd(), "dist");
    app.use(express.static(distPath));
    app.get("*", (req, res) => {
      res.sendFile(path.join(distPath, "index.html"));
    });
  }

  app.listen(PORT, "0.0.0.0", () => {
    console.log(`Live Preview backend Active on HTTP://localhost:${PORT}`);
  });
}

startServer();
