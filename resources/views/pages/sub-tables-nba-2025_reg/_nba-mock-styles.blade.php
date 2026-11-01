<style>
.nba-mock-card {
    overflow: hidden;
    max-width: 100%;
}
@media (min-width: 1201px) {
    .nba-mock-card.nba-mock-pair-left,
    .nba-mock-card.nba-mock-pair-left + .blue-solid-table {
        align-self: start;
    }
    .nba-mock-card.nba-mock-pair-left {
        display: flex;
        flex-direction: column;
        min-height: 0;
    }
    .nba-mock-card.nba-mock-pair-left > .border-blue-outline-header,
    .nba-mock-card.nba-mock-pair-left > [class*="-toggle-bar"] {
        flex: 0 0 auto;
    }
    .nba-mock-card.nba-mock-pair-left > [class*="-toggle-bar"] {
        margin-top: 8px !important;
        margin-bottom: 0 !important;
    }
    .nba-mock-card .nba-mock-scroll {
        flex: 1 1 auto;
        min-height: 0;
        overflow-x: hidden;
        overflow-y: auto;
        overscroll-behavior: contain;
        -webkit-overflow-scrolling: touch;
    }
    .nba-mock-card .nba-mock-table thead tr.nba-mock-head th {
        position: sticky;
        top: 0;
        z-index: 3;
    }
}
@media (max-width: 1200px) {
    .nba-mock-card.nba-mock-pair-left {
        height: auto !important;
    }
    .nba-mock-card .nba-mock-scroll {
        overflow: visible;
    }
}
.nba-mock-card .nba-mock-table {
    height: auto !important;
    min-height: 0 !important;
    width: 100% !important;
    max-width: 100%;
    min-width: 0 !important;
    table-layout: fixed;
    border-collapse: collapse;
    background: #fff;
}
.nba-mock-card .nba-mock-table thead tr.nba-mock-head th {
    background: #000 !important;
    color: #fff !important;
    font-size: 8px;
    font-weight: 700;
    text-align: center !important;
    padding: 4px 2px !important;
    border-right: 1px solid #2a2a2a;
    letter-spacing: 0;
    white-space: normal !important;
    line-height: 1.15;
    word-break: break-word;
}
.nba-mock-card .nba-mock-table col.nba-col-time { width: 18%; }
.nba-mock-card .nba-mock-table col.nba-col-foe { width: 16%; }
.nba-mock-card .nba-mock-table col.nba-col-fw { width: 26%; }
.nba-mock-card .nba-mock-table col.nba-col-main { width: 26%; }
.nba-mock-card .nba-mock-table col.nba-col-ou { width: 14%; }
.nba-mock-card .nba-mock-table tbody tr.game-row:not(.week-header) td {
    height: 48px;
    padding-top: 2px !important;
    padding-bottom: 2px !important;
}
.nba-mock-card .nba-mock-table tbody td {
    vertical-align: middle;
    border-right: 1px solid #111;
    border-bottom: 1px solid #111;
    background: #fff;
    overflow: hidden;
    max-width: 0;
    box-sizing: border-box;
}
.nba-mock-card .nba-mock-table tbody tr.week-header {
    background: #000 !important;
}
.nba-mock-card .nba-mock-table tbody tr.week-header td {
    background: #000 !important;
    background-image: none !important;
    color: #fff !important;
    text-align: center !important;
    font-size: 10px !important;
    font-weight: 800 !important;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    padding: 3px 4px !important;
    border: 1px solid #BA9653 !important;
}
.nba-mock-card .nba-mock-gametime {
    background-color: #d3dae4 !important;
    background-image: url('/img/nbaback.jpg') !important;
    background-size: cover !important;
    background-position: center !important;
    text-align: center !important;
    padding: 2px 2px !important;
    color: #111 !important;
    overflow: hidden;
}
.nba-mock-card .nba-mock-gametime-name {
    font-size: 8px;
    font-weight: 800;
    letter-spacing: 0;
    text-transform: uppercase;
    line-height: 1.15;
    color: #111 !important;
    overflow: hidden;
    overflow-wrap: anywhere;
    word-break: break-word;
    max-width: 100%;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
}
.nba-mock-card .nba-mock-gametime-tip {
    margin-top: 1px;
    font-size: 7px;
    font-weight: 700;
    color: #111 !important;
}
.nba-mock-card .nba-mock-foelast {
    text-align: center !important;
    padding: 1px 2px !important;
    background: #fff !important;
    overflow: hidden;
}
.nba-mock-card .nba-mock-foelast-opp,
.nba-mock-card .nba-mock-foelast-score {
    color: #FF4C00 !important;
    font-weight: 800;
    font-size: 9px;
    line-height: 1.1;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    max-width: 100%;
}
.nba-mock-card .nba-mock-foelast-logo {
    width: 18px;
    height: 18px;
    margin: 1px auto;
    border-radius: 50%;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}
.nba-mock-card .nba-mock-foelast-logo img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}
.nba-mock-card .nba-mock-fireworks {
    padding: 1px 2px !important;
    background: #fff !important;
    text-align: center !important;
}
.nba-mock-card .nba-mock-fireworks-pill {
    display: block;
    background: #e5e7eb;
    border-radius: 6px;
    padding: 1px 3px;
    font-size: 7px;
    font-weight: 700;
    color: #111;
    margin-bottom: 1px;
    line-height: 1.15;
    word-break: break-word;
}
.nba-mock-card .nba-mock-fireworks-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 2px;
}
.nba-mock-card .nba-mock-fireworks-grid span {
    display: block;
    font-size: 8px;
    font-weight: 700;
    color: #111;
}
.nba-mock-card .nba-mock-fireworks-grid b {
    display: block;
    font-size: 9px;
    color: #007A33;
    font-weight: 800;
}
.nba-mock-card .nba-mock-main {
    padding: 1px 2px !important;
    background: #fff !important;
}
.nba-mock-card .nba-mock-main-box {
    border: 1px solid #111;
    border-radius: 6px;
    background: #f3f4f6;
    display: grid;
    grid-template-columns: minmax(0, 1.4fr) minmax(0, 0.8fr) 18px 14px;
    align-items: center;
    column-gap: 2px;
    min-height: 28px;
    height: 28px;
    padding: 1px 3px;
    font-weight: 800;
    font-size: 8px;
    line-height: 1.1;
    color: #111;
    overflow: hidden;
}
.nba-mock-card .nba-mock-main-score {
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    text-align: left;
}
.nba-mock-card .nba-mock-main-line,
.nba-mock-card .nba-mock-main-role {
    font-size: 8px;
    font-weight: 800;
    white-space: nowrap;
    text-align: center;
    overflow: hidden;
    text-overflow: ellipsis;
}
.nba-mock-card .nba-mock-main-icon {
    width: 14px;
    height: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.nba-mock-card .nba-mock-main-box img {
    width: 14px;
    height: 14px;
    object-fit: contain;
    display: block;
}
.nba-mock-card .nba-mock-ouspin {
    text-align: center !important;
    padding: 1px 1px !important;
    background: #fff !important;
}
.nba-mock-card .nba-mock-ou-ring {
    width: 34px;
    height: 34px;
    max-width: 100%;
    margin: 0 auto;
    border-radius: 50%;
    border: 2px solid #ff6b2c;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    line-height: 1;
    background: #fff;
}
.nba-mock-card .nba-mock-ou-num,
.nba-mock-card .nba-mock-ou-label {
    color: #ff6b2c;
    font-weight: 800;
}
.nba-mock-card .nba-mock-ou-num { font-size: 9px; }
.nba-mock-card .nba-mock-ou-label {
    font-size: 6px;
    margin-top: 0;
    white-space: nowrap;
    line-height: 1;
}
.nba-mock-card .nba-mock-ou-arrow {
    width: 12px;
    height: 12px;
    margin: 1px 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: transparent;
}
.nba-mock-card .nba-mock-ou-arrow img {
    width: 12px;
    height: 12px;
    object-fit: contain;
    display: block;
}
@media (max-width: 767px) {
    .nba-mock-card {
        overflow-x: hidden;
        width: 100%;
    }
    .nba-mock-card .nba-mock-table tbody tr.game-row:not(.week-header) td {
        height: auto;
        min-height: 44px;
    }
    .nba-mock-card .nba-mock-main-box {
        height: auto;
        min-height: 44px;
        grid-template-columns: minmax(0, 1.2fr) minmax(0, 0.7fr) 16px 12px;
    }
    .nba-mock-card .nba-mock-ou-ring {
        width: 32px;
        height: 32px;
    }
}
</style>
<script>
window.nbaMockDefaultQuarter = window.nbaMockDefaultQuarter || {};
window.syncNbaMockScheduleHeight = function () {
    document.querySelectorAll('.nba-mock-card.nba-mock-pair-left').forEach(function (left) {
        var right = left.nextElementSibling;
        if (window.matchMedia('(max-width: 1200px)').matches || !right || !right.classList.contains('blue-solid-table')) {
            left.style.height = '';
            return;
        }
        left.style.height = 'auto';
        var rightH = Math.round(right.scrollHeight || right.getBoundingClientRect().height);
        if (rightH > 0) {
            left.style.height = rightH + 'px';
        }
    });
};
document.addEventListener('DOMContentLoaded', function () {
    if (typeof window.syncNbaMockScheduleHeight === 'function') {
        window.syncNbaMockScheduleHeight();
        window.addEventListener('resize', window.syncNbaMockScheduleHeight);
        if (window.ResizeObserver) {
            document.querySelectorAll('.nba-mock-card.nba-mock-pair-left').forEach(function (left) {
                var right = left.nextElementSibling;
                if (right) {
                    new ResizeObserver(window.syncNbaMockScheduleHeight).observe(right);
                }
            });
        }
    }
});
</script>
