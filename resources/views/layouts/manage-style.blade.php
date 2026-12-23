{{-- شكل موحد لصفحتي إدارة المشاريع والتصنيفات --}}
<style>
    .pm { max-width: 960px; margin: 0 auto; }
    .pm-head { display: flex; flex-wrap: wrap; align-items: end; justify-content: space-between; gap: 18px; padding: 26px; margin-bottom: 16px; border-radius: 22px; color: #fff; }
    .pm-head h1 { font-size: 26px; font-weight: 800; }
    .pm-head p { font-size: 14px; color: #b9c8d9; }
    .pm-head form { display: flex; gap: 8px; flex: 0 1 380px; }
    .pm-head input { flex: 1; min-width: 0; padding: 9px 14px; color: var(--ink); }
    main .pm-gold { background: var(--gold); color: var(--navy); }
    .pm-list { background: #fff; border: 1px solid var(--line); border-radius: 18px; }
    .pm-row { display: flex; align-items: center; gap: 14px; padding: 12px 16px; border-bottom: 1px solid var(--line); }
    .pm-row:last-child { border-bottom: 0; }
    .pm-id { flex: none; width: 34px; text-align: center; font-size: 13px; font-weight: 700; color: var(--mute); }
    .pm-name { flex: 1; min-width: 0; }
    .pm-name input { width: 100%; padding: 8px 12px; font-weight: 700; }
    .pm-name input.changed { border-color: var(--gold); background-color: #fdf9ee; }
    .pm-name small { display: block; margin: 5px 4px 0; font-size: 12.5px; line-height: 1.6; color: var(--mute); }
    .pm-sum { flex: none; text-align: left; }
    .pm-sum strong { display: block; font-size: 15px; }
    .pm-sum span { font-size: 12.5px; color: var(--mute); }
    main .pm-del { background: #fdeeec; color: var(--danger); }
    .pm-save { position: sticky; bottom: 14px; display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 14px; padding: 12px 16px; border-radius: 16px; background: var(--navy); color: #fff; font-weight: 600; box-shadow: 0 16px 34px -14px rgba(10, 28, 51, .7); }
    .pm-save[hidden] { display: none; }
    @media (max-width: 767px) {
        .pm-save { bottom: 78px; }
        .pm-row { flex-wrap: wrap; gap: 8px 10px; }
        .pm-name { flex-basis: calc(100% - 50px); }
        .pm-sum { display: flex; align-items: baseline; gap: 10px; padding-right: 48px; }
    }
</style>
