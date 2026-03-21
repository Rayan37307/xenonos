<nav style="display: flex; justify-content: space-between; align-items: center; padding: 16px 32px; background: rgba(15, 19, 29, 0.8); backdrop-filter: blur(24px); border-bottom: 1px solid rgba(70, 69, 84, 0.5);">
  <div style="display: flex; gap: 8px;">
    <button style="padding: 8px 16px; background: rgba(49, 53, 64, 1); border: 1px solid rgba(70, 69, 84, 0.15); border-radius: 8px; cursor: pointer;">
      <span style="color: rgba(192, 193, 255, 1); font-family: Manrope, sans-serif; font-weight: 700; font-size: 10px; letter-spacing: 0.5px; text-transform: uppercase;">Settings</span>
    </button>
    <button style="padding: 8px; border-radius: 8px; background: transparent; border: none; cursor: pointer;">
      <span style="color: rgba(148, 163, 184, 1); font-family: Manrope, sans-serif; font-weight: 700; font-size: 10px; letter-spacing: 0.5px; text-transform: uppercase;">Support</span>
    </button>
  </div>
  
  <div style="display: flex; align-items: center; gap: 16px;">
    <input type="text" placeholder="Search projects..." style="padding: 9px 16px 10px 40px; background: rgba(21, 29, 50, 1); border: none; border-radius: 12px; color: rgba(71, 85, 105, 1); font-size: 14px; font-family: Inter, sans-serif;" />
  </div>
  
  <div style="display: flex; align-items: center; gap: 12px;">
    <img src="{{ asset('images/node-16.png') }}" style="width: 32px; height: 32px; border-radius: 9999px; border: 1px solid rgba(192, 193, 255, 0.2);" alt="avatar" />
    <span style="color: rgba(255, 255, 255, 0.62); font-family: Inter, sans-serif; font-weight: 500; font-size: 14px;">{{ Auth::user()->name ?? 'Alex Rivera' }}</span>
  </div>
</nav>
