{{-- Results Center — same $results tiles as /romper-lobby --}}
@php
    $results = $results ?? [];
@endphp

<section class="hv2-results" id="results-center" aria-labelledby="hv2-results-title">
    <div class="global-shape style-2" aria-hidden="true">
        <img src="{{ asset('peredion/assets/img/shapes/shape-1.png') }}" alt="">
    </div>
    <div class="container">
        <div class="section-title hv2-results-head">
            <h3 class="sub-title">Results Center</h3>
            <h2 class="title" id="hv2-results-title">Detailed Reports</h2>
            <p class="hv2-results-lead">Live win / loss / profit boards — same ledger as the Romper Lobby.</p>
        </div>

        @if($results === [])
            <p class="hv2-results-empty">No report data yet. Check back after the next ledger update.</p>
        @else
            <div class="hv2-results-grid">
                @foreach($results as $box)
                    @php
                        $title = (string) ($box['title'] ?? 'Report');
                        $wins = (int) ($box['wins'] ?? 0);
                        $loss = (int) ($box['loss'] ?? 0);
                        $profit = (string) ($box['profit'] ?? '0');
                        $leagues = $box['leagues'] ?? [];
                        $total = $wins + $loss;
                        $rate = $total > 0 ? round(($wins / $total) * 100) : 0;
                        $profitTrim = ltrim($profit);
                        $isLoss = is_string($profit) && str_starts_with($profitTrim, '-');
                        $isWin = !$isLoss && $profitTrim !== '0' && $profitTrim !== '';
                        $slug = \Illuminate\Support\Str::slug($title);
                    @endphp
                    <article class="hv2-results-card{{ $leagues !== [] ? ' hv2-results-card--core' : '' }}" data-report="{{ $slug }}">
                        <header class="hv2-results-card-head">
                            <h3 class="hv2-results-card-title">{{ $title }}</h3>
                            <span class="hv2-results-record">{{ $wins }}-{{ $loss }}</span>
                        </header>

                        <div class="hv2-results-stats">
                            <div class="hv2-results-stat">
                                <span class="hv2-results-stat-k">Wins</span>
                                <span class="hv2-results-stat-v hv2-results-stat-v--win">{{ $wins }}</span>
                            </div>
                            <div class="hv2-results-stat">
                                <span class="hv2-results-stat-k">Loss</span>
                                <span class="hv2-results-stat-v hv2-results-stat-v--loss">{{ $loss }}</span>
                            </div>
                            <div class="hv2-results-stat hv2-results-stat--profit">
                                <span class="hv2-results-stat-k">Profit</span>
                                <span class="hv2-results-profit {{ $isLoss ? 'is-loss' : ($isWin ? 'is-win' : '') }}">{{ $profit }}</span>
                            </div>
                        </div>

                        <div class="hv2-results-rate" aria-label="Win rate {{ $rate }} percent">
                            <div class="hv2-results-rate-meta">
                                <span>Win rate</span>
                                <span>{{ $total > 0 ? $rate . '%' : '—' }}</span>
                            </div>
                            <div class="hv2-results-rate-track">
                                <div class="hv2-results-rate-fill" style="width: {{ $total > 0 ? $rate : 0 }}%"></div>
                            </div>
                        </div>

                        @if($leagues !== [])
                            <ul class="hv2-results-leagues">
                                @foreach($leagues as $league)
                                    @php
                                        $leagueProfit = (int) ($league['profit'] ?? 0);
                                        $leagueLabel = $league['label'] ?? $league['league'] ?? '';
                                        $lWin = (int) ($league['win'] ?? 0);
                                        $lLoss = (int) ($league['loss'] ?? 0);
                                    @endphp
                                    <li class="hv2-results-league{{ !empty($league['is_default']) ? ' is-default' : '' }}">
                                        <span class="hv2-results-league-name">{{ $leagueLabel }}</span>
                                        <span class="hv2-results-league-record">{{ $lWin }}-{{ $lLoss }}</span>
                                        <span class="hv2-results-league-profit {{ $leagueProfit > 0 ? 'is-win' : ($leagueProfit < 0 ? 'is-loss' : '') }}">
                                            {{ $leagueProfit > 0 ? '+' . $leagueProfit : $leagueProfit }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif

        <div class="hv2-results-actions">
            <a class="prd-btn-1" href="{{ url('romper-lobby') }}">
                Open Lobby <i class="fa-duotone fa-arrow-right"></i>
            </a>
            <a class="prd-btn-4 hv2-results-btn-ghost" href="{{ url('alltime') }}">
                All Time <i class="fa-duotone fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
