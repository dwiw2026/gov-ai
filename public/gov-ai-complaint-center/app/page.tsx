'use client'

import { useState } from 'react'
import {
  Activity,
  AlertTriangle,
  ArrowDownRight,
  ArrowUpRight,
  BarChart3,
  Bell,
  Bot,
  CheckCircle2,
  ChevronDown,
  Clock3,
  FileText,
  Filter,
  LayoutDashboard,
  LifeBuoy,
  ListFilter,
  Menu,
  MessageCircle,
  MoreHorizontal,
  Paperclip,
  Search,
  Send,
  Settings,
  ShieldCheck,
  Sparkles,
  ThumbsUp,
  Timer,
  Users,
  X,
  MapPin,
  RefreshCw,
  Radio,
  Navigation,
  Layers3,
} from 'lucide-react'

const complaints = [
  { id: 'ADUAN-000127', title: 'Lampu jalan mati di Jl. Sudirman', category: 'Infrastruktur', agency: 'Dinas Perhubungan', status: 'Menunggu', priority: 'Tinggi', time: '8 menit lalu', initials: 'AR', tone: 'blue' },
  { id: 'ADUAN-000126', title: 'Sampah menumpuk di Pasar Baru', category: 'Kebersihan', agency: 'Dinas Lingkungan Hidup', status: 'Diproses', priority: 'Sedang', time: '24 menit lalu', initials: 'SN', tone: 'orange' },
  { id: 'ADUAN-000125', title: 'Pungutan liar di area parkir', category: 'Pelayanan Publik', agency: 'Inspektorat Kota', status: 'Selesai', priority: 'Tinggi', time: '1 jam lalu', initials: 'DK', tone: 'green' },
  { id: 'ADUAN-000124', title: 'Banjir menggenangi RT 04/RW 02', category: 'Kebencanaan', agency: 'BPBD Kota', status: 'Diproses', priority: 'Kritis', time: '2 jam lalu', initials: 'MS', tone: 'purple' },
  { id: 'ADUAN-000123', title: 'Trotoar rusak membahayakan pejalan kaki', category: 'Infrastruktur', agency: 'Dinas PUPR', status: 'Menunggu', priority: 'Sedang', time: '3 jam lalu', initials: 'FA', tone: 'teal' },
]

const incidents = [
  { id: 'INC-240518-01', title: 'Genangan air di Jalan Benteng Pancasila', area: 'Meri • Magersari', status: 'Baru', type: 'Banjir', time: '8 menit lalu', x: '30%', y: '38%', tone: 'red', response: 'Tim BPBD belum ditugaskan' },
  { id: 'INC-240518-02', title: 'Pohon tumbang menutup akses warga', area: 'Wates • Magersari', status: 'Diproses', type: 'Pohon tumbang', time: '24 menit lalu', x: '55%', y: '26%', tone: 'orange', response: 'Petugas DLH menuju lokasi' },
  { id: 'INC-240518-03', title: 'Lampu penerangan jalan padam', area: 'Kedundung • Magersari', status: 'Selesai', type: 'PJU', time: '1 jam lalu', x: '72%', y: '57%', tone: 'green', response: 'Ditangani Dinas Perhubungan' },
  { id: 'INC-240518-04', title: 'Saluran drainase perlu dibersihkan', area: 'Prajurit Kulon', status: 'Diproses', type: 'Drainase', time: '2 jam lalu', x: '43%', y: '69%', tone: 'orange', response: 'Menunggu verifikasi lapangan' },
  { id: 'INC-240518-05', title: 'Sampah menumpuk di sekitar pasar', area: 'Kranggan', status: 'Selesai', type: 'Kebersihan', time: '3 jam lalu', x: '76%', y: '30%', tone: 'green', response: 'Selesai diangkut petugas' },
]

const navItems = [
  { label: 'Ringkasan', icon: LayoutDashboard, active: true },
  { label: 'Semua Aduan', icon: FileText, count: '1.248' },
  { label: 'Perlu Tindakan', icon: AlertTriangle, count: '37', danger: true },
  { label: 'Analitik', icon: BarChart3 },
]

function StatCard({ label, value, change, icon: Icon, accent, note }: { label: string; value: string; change: string; icon: typeof Activity; accent: string; note: string }) {
  return (
    <div className="stat-card">
      <div className="stat-top"><span>{label}</span><div className={`stat-icon ${accent}`}><Icon size={18} /></div></div>
      <div className="stat-value">{value}</div>
      <div className="stat-foot"><span className={change.startsWith('+') ? 'positive' : 'negative'}>{change.startsWith('+') ? <ArrowUpRight size={14} /> : <ArrowDownRight size={14} />}{change}</span><span>{note}</span></div>
    </div>
  )
}

function Badge({ children, type }: { children: React.ReactNode; type: string }) { return <span className={`badge ${type.toLowerCase()}`}>{children}</span> }

export default function Page() {
  const [selected, setSelected] = useState(complaints[0])
  const [query, setQuery] = useState('')
  const [sidebarOpen, setSidebarOpen] = useState(false)
  const [notice, setNotice] = useState('')
  const [selectedIncident, setSelectedIncident] = useState(incidents[0])
  const [district, setDistrict] = useState('Semua kecamatan')
  const filtered = complaints.filter((item) => item.title.toLowerCase().includes(query.toLowerCase()) || item.id.toLowerCase().includes(query.toLowerCase()))

  return (
    <main className="app-shell">
      <aside className={`sidebar ${sidebarOpen ? 'open' : ''}`}>
        <div className="brand"><div className="brand-mark"><ShieldCheck size={21} /></div><div><strong>GOV AI</strong><span>COMPLAINT CENTER</span></div><button className="close-mobile" onClick={() => setSidebarOpen(false)} aria-label="Tutup menu"><X size={18} /></button></div>
        <div className="workspace"><div className="workspace-icon">DK</div><div><b>Pemkot Mojokerto</b><span>Admin Workspace</span></div><ChevronDown size={15} /></div>
        <nav><div className="nav-label">WORKSPACE</div>{navItems.map(({ label, icon: Icon, active, count, danger }) => <button key={label} className={`nav-item ${active ? 'active' : ''}`}><Icon size={18} /><span>{label}</span>{count && <em className={danger ? 'nav-danger' : ''}>{count}</em>}</button>)}<div className="nav-label second">SISTEM</div><button className="nav-item"><Bot size={18} /><span>AI Monitoring</span><span className="live-dot" /></button><button className="nav-item"><Settings size={18} /><span>Pengaturan</span></button></nav>
        <div className="sidebar-bottom"><div className="system-card"><div className="pulse"><span /></div><div><b>Semua sistem normal</b><small>Terakhir diperiksa 2 menit lalu</small></div></div><div className="profile"><div className="avatar navy">RP</div><div><b>Raka Pratama</b><small>Super Admin</small></div><MoreHorizontal size={18} /></div></div>
      </aside>
      {sidebarOpen && <button className="sidebar-overlay" onClick={() => setSidebarOpen(false)} aria-label="Tutup sidebar" />}
      <section className="content-area">
        <header className="topbar"><button className="mobile-menu" onClick={() => setSidebarOpen(true)} aria-label="Buka menu"><Menu size={20} /></button><div className="breadcrumbs"><span>Workspace</span><b>/</b><strong>Ringkasan</strong></div><div className="top-actions"><button className="icon-button" aria-label="Notifikasi"><Bell size={19} /><i /></button><div className="top-avatar">RP</div></div></header>
        <div className="page-content">
          <div className="page-heading"><div><div className="eyebrow"><span className="live-dot" /> LIVE OVERVIEW • MOJOKERTO</div><h1>Selamat pagi, Raka</h1><p>Pantau dan kelola aduan warga secara cerdas dan efisien.</p></div><button className="date-picker"><Clock3 size={16} /> 12–18 Mei 2024 <ChevronDown size={15} /></button></div>
          <div className="stats-grid"><StatCard label="Total Aduan" value="1,248" change="+12.5%" note="vs. minggu lalu" icon={FileText} accent="blue-bg" /><StatCard label="Perlu Tindakan" value="37" change="+4.2%" note="dari kemarin" icon={AlertTriangle} accent="orange-bg" /><StatCard label="Rata-rata Respons" value="2j 14m" change="-18.7%" note="lebih cepat" icon={Timer} accent="green-bg" /><StatCard label="Kepuasan Warga" value="94.2%" change="+2.1%" note="dari bulan lalu" icon={ThumbsUp} accent="purple-bg" /></div>
          <section className="panel incident-map-panel"><div className="panel-header map-heading"><div><div className="section-kicker"><MapPin size={14} /> OPERATIONS MAP</div><h2>Peta Kejadian Kota Mojokerto</h2><p>Pantau persebaran laporan warga dan progres penanganan secara real-time.</p></div><div className="map-tools"><label className="map-select"><Layers3 size={14} /><select aria-label="Pilih kecamatan" value={district} onChange={(e) => setDistrict(e.target.value)}><option>Semua kecamatan</option><option>Magersari</option><option>Prajurit Kulon</option><option>Kranggan</option></select><ChevronDown size={14} /></label><span className="sync-status"><RefreshCw size={13} /> Sinkron 2 mnt lalu</span></div></div><div className="map-layout"><div className="map-canvas" role="img" aria-label="Peta skematik kejadian Kota Mojokerto"><div className="map-grid" /><div className="river-line" /><div className="district-label label-one">Magersari</div><div className="district-label label-two">Prajurit Kulon</div><div className="district-label label-three">Kranggan</div><div className="district-label label-four">Prajurit Wetan</div>{incidents.map((incident) => <button key={incident.id} className={`map-marker ${incident.tone} ${selectedIncident.id === incident.id ? 'selected' : ''}`} style={{ left: incident.x, top: incident.y }} onClick={() => setSelectedIncident(incident)} aria-label={`Pilih kejadian ${incident.title}`}><span><MapPin size={15} /></span></button>)}</div><div className="map-side"><div className="map-side-title"><div><span className="detail-label">KEJADIAN TERPILIH</span><h3>{selectedIncident.title}</h3></div><span className={`mini-status ${selectedIncident.status.toLowerCase()}`}>{selectedIncident.status}</span></div><p className="map-location"><Navigation size={13} /> {selectedIncident.area}</p><div className="map-response"><Radio size={15} /><span>{selectedIncident.response}</span></div><div className="incident-meta"><div><b>{selectedIncident.type}</b><small>Kategori</small></div><div><b>{selectedIncident.time}</b><small>Masuk</small></div></div><div className="map-legend"><span><i className="legend-pin red" /> Baru <b>1</b></span><span><i className="legend-pin orange" /> Diproses <b>2</b></span><span><i className="legend-pin green" /> Selesai <b>2</b></span></div></div></div></section>
          <div className="insight-grid"><section className="panel trend-panel"><div className="panel-header"><div><h2>Tren Aduan Masuk</h2><p>Jumlah aduan berdasarkan kanal</p></div><button className="select-button">7 hari terakhir <ChevronDown size={15} /></button></div><div className="legend"><span><i className="legend-dot blue" />Total Aduan</span><span><i className="legend-dot yellow" />Selesai</span></div><div className="chart"><div className="y-axis"><span>300</span><span>200</span><span>100</span><span>0</span></div><div className="chart-area"><div className="grid-lines"><i /><i /><i /><i /></div><svg viewBox="0 0 640 180" preserveAspectRatio="none" aria-label="Grafik tren aduan"><path className="area" d="M0,127 C25,116 42,111 66,119 S105,139 132,114 S167,92 198,111 S234,125 265,99 S302,78 332,104 S366,137 397,91 S436,64 464,90 S500,105 530,70 S568,65 596,45 S623,52 640,26 L640,180 L0,180Z" /><path className="line" d="M0,127 C25,116 42,111 66,119 S105,139 132,114 S167,92 198,111 S234,125 265,99 S302,78 332,104 S366,137 397,91 S436,64 464,90 S500,105 530,70 S568,65 596,45 S623,52 640,26" /><path className="secondary-line" d="M0,150 C28,149 44,141 66,148 S105,157 132,146 S167,132 198,142 S234,150 265,137 S302,121 332,142 S366,152 397,130 S436,105 464,123 S500,133 530,110 S568,115 596,91 S623,101 640,76" /></svg><div className="x-axis"><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span></div></div></div></section><section className="panel channel-panel"><div className="panel-header"><div><h2>Distribusi Kanal</h2><p>Sumber aduan warga</p></div><button className="more-button" aria-label="Opsi lainnya"><MoreHorizontal size={18} /></button></div><div className="donut-wrap"><div className="donut"><div><strong>1,248</strong><span>Total Aduan</span></div></div><div className="channel-legend"><span><i className="legend-dot telegram" />Telegram <b>46%</b></span><span><i className="legend-dot web" />Portal Web <b>32%</b></span><span><i className="legend-dot whatsapp" />WhatsApp <b>15%</b></span><span><i className="legend-dot other" />Lainnya <b>7%</b></span></div></div></section></div>
          <section className="panel complaints-panel"><div className="panel-header queue-header"><div><h2>Antrean Aduan</h2><p>Prioritaskan aduan yang membutuhkan perhatian Anda</p></div><button className="outline-button"><ListFilter size={16} /> Lihat semua</button></div><div className="toolbar"><div className="search-box"><Search size={17} /><input aria-label="Cari aduan" placeholder="Cari nomor aduan atau kata kunci..." value={query} onChange={(e) => setQuery(e.target.value)} /></div><button className="filter-button"><Filter size={16} /> Filter <span>3</span></button></div><div className="table-wrap"><table><thead><tr><th>ADUAN</th><th>KATEGORI</th><th>STATUS</th><th>PRIORITAS</th><th>WAKTU</th><th /></tr></thead><tbody>{filtered.map((item) => <tr key={item.id} className={selected.id === item.id ? 'selected-row' : ''} onClick={() => setSelected(item)}><td><div className="complaint-title"><div className={`avatar ${item.tone}`}>{item.initials}</div><div><b>{item.title}</b><small>{item.id}</small></div></div></td><td><span className="category">{item.category}</span><small className="agency">{item.agency}</small></td><td><Badge type={item.status}>{item.status}</Badge></td><td><Badge type={item.priority}>{item.priority}</Badge></td><td className="time">{item.time}</td><td><button className="row-more" aria-label="Opsi aduan"><MoreHorizontal size={17} /></button></td></tr>)}</tbody></table></div></section>
          <section className="detail-panel"><div className="detail-head"><div><div className="detail-id"><span className="live-dot" /> {selected.id}</div><h2>{selected.title}</h2><p>Dikirim melalui Telegram • Hari ini, 09:42 WIB</p></div><button className="close-detail" aria-label="Tutup detail"><X size={18} /></button></div><div className="detail-grid"><div><div className="detail-label">RINGKASAN AI</div><div className="ai-summary"><Sparkles size={18} /><p>Aduan terkait fasilitas penerangan jalan umum. Lokasi terdeteksi dengan jelas dan membutuhkan verifikasi lapangan.</p></div><div className="detail-fields"><div><span>Kategori</span><b>Infrastruktur <ChevronDown size={13} /></b></div><div><span>Instansi Tujuan</span><b>Dinas Perhubungan <ChevronDown size={13} /></b></div><div><span>Lokasi</span><b>Jl. Sudirman, Jakarta Pusat</b></div><div><span>Sentimen</span><b className="sentiment"><span />Netral</b></div></div></div><div className="timeline"><div className="detail-label">AKTIVITAS</div><div className="timeline-item"><span className="timeline-icon green"><CheckCircle2 size={14} /></span><div><b>Aduan diterima</b><small>Hari ini, 09:42 WIB</small></div></div><div className="timeline-item"><span className="timeline-icon purple"><Sparkles size={14} /></span><div><b>AI selesai menganalisis</b><small>Kategori: Infrastruktur • 98% yakin</small></div></div><div className="timeline-item"><span className="timeline-icon blue"><Send size={14} /></span><div><b>Dikirim ke Dinas Perhubungan</b><small>Menunggu konfirmasi penerimaan</small></div></div></div></div><div className="detail-actions"><button className="outline-button"><Paperclip size={16} /> Lihat lampiran <span>2</span></button><button className="primary-button" onClick={() => setNotice('Aduan berhasil ditandai untuk diproses.')}><Send size={16} /> Kirim ke instansi</button></div>{notice && <div className="toast"><CheckCircle2 size={17} />{notice}<button onClick={() => setNotice('')} aria-label="Tutup notifikasi"><X size={15} /></button></div>}</section>
        </div>
      </section>
    </main>
  )
}
