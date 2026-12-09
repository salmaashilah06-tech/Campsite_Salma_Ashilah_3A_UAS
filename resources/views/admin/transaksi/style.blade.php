<style>
    .ad-wrap { max-width: 1200px; }
    .ad-head { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 18px; }
    .ad-title { font-size: 1.4rem; font-weight: 700; color: #1a3d2f; margin: 0; }

    .ad-alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 14px; font-size: .92rem; }
    .ad-alert.ok  { background: #e3f4ea; color: #1f6b3f; border: 1px solid #b9e2c9; }
    .ad-alert.err { background: #fdeaea; color: #a32b2b; border: 1px solid #f3c2c2; }

    .ad-filter { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 18px; }
    .ad-filter input, .ad-filter select,
    .ad-field input, .ad-field select, .ad-field textarea {
        padding: 9px 12px; border: 1px solid #cfd8d3; border-radius: 8px;
        font-size: .92rem; background: #fff; font-family: inherit; width: 100%; box-sizing: border-box;
    }
    .ad-filter input { min-width: 260px; width: auto; }
    .ad-filter select { width: auto; }
    .ad-filter input:focus, .ad-filter select:focus,
    .ad-field input:focus, .ad-field select:focus, .ad-field textarea:focus { outline: none; border-color: #1a4a3a; }

    .ad-btn {
        display: inline-block; padding: 8px 15px; border: 0; border-radius: 8px;
        font-size: .86rem; font-weight: 600; cursor: pointer; text-decoration: none;
        font-family: inherit; line-height: 1.2;
    }
    .ad-btn.main   { background: #1a4a3a; color: #fff; }
    .ad-btn.soft   { background: #e8eeeb; color: #1a3d2f; }
    .ad-btn.warn   { background: #f2c14e; color: #3b2f00; }
    .ad-btn.danger { background: #c0392b; color: #fff; }
    .ad-btn:hover  { opacity: .88; }
    .ad-btn.off    { background: #eef1ef; color: #aab3ae; pointer-events: none; }

    .ad-card { background: #fff; border-radius: 12px; box-shadow: 0 1px 4px rgba(0,0,0,.08); overflow-x: auto; }
    .ad-table { width: 100%; border-collapse: collapse; font-size: .9rem; }
    .ad-table th { background: #1a4a3a; color: #fff; text-align: left; padding: 12px 14px; font-weight: 600; white-space: nowrap; }
    .ad-table td { padding: 12px 14px; border-bottom: 1px solid #eef1ef; vertical-align: middle; }
    .ad-table tbody tr:hover { background: #f8faf9; }
    .ad-empty { text-align: center; color: #7b8a83; padding: 28px !important; }
    .ad-actions { display: flex; flex-wrap: wrap; gap: 6px; }
    .ad-actions form { margin: 0; }

    .ad-badge { display: inline-block; padding: 4px 11px; border-radius: 999px; font-size: .78rem; font-weight: 600; }
    .ad-badge.admin { background: #fde7c8; color: #8a5300; }
    .ad-badge.user  { background: #d9f1e2; color: #1f6b3f; }

    .ad-form { background: #fff; border-radius: 12px; box-shadow: 0 1px 4px rgba(0,0,0,.08); padding: 24px; max-width: 640px; }
    .ad-field { margin-bottom: 16px; }
    .ad-field label { display: block; font-weight: 600; color: #1a3d2f; margin-bottom: 6px; font-size: .9rem; }
    .ad-field textarea { min-height: 110px; resize: vertical; }
    .ad-hint { color: #a32b2b; font-size: .82rem; margin-top: 4px; }

    .ad-detail { width: 100%; border-collapse: collapse; font-size: .93rem; }
    .ad-detail th { text-align: left; width: 200px; padding: 13px 0; color: #5b6560; font-weight: 600; border-bottom: 1px solid #eef1ef; }
    .ad-detail td { padding: 13px 0; border-bottom: 1px solid #eef1ef; }
    .ad-detail tr:last-child th, .ad-detail tr:last-child td { border-bottom: 0; }

    .ad-pager { display: flex; justify-content: space-between; align-items: center; margin-top: 16px; font-size: .88rem; color: #5b6560; }

    .ad-btn.ok     { background: #2e8b57; color: #fff; }
    .ad-badge.pending, .ad-badge.waiting { background: #fff3cd; color: #8a6d00; }
    .ad-badge.confirmed { background: #d7e8fb; color: #1b5aa6; }
    .ad-badge.verified, .ad-badge.completed { background: #d9f1e2; color: #1f6b3f; }
    .ad-badge.rejected { background: #fdeaea; color: #a32b2b; }
    .ad-badge.cancelled, .ad-badge.belum { background: #e4e6e5; color: #5b6560; }
    .ad-proof { max-width: 100%; max-height: 420px; border-radius: 8px; border: 1px solid #eef1ef; }
</style>