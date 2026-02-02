<?php include '../header.php'; ?>

<style>
    body {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 50%, #f1f5f9 100%);
        min-height: 100vh;
        font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, sans-serif;
        color: #0f172a;
        margin: 0;
        padding: 0;
        position: relative;
    }

    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: 
            linear-gradient(45deg, transparent 48%, rgba(34, 197, 94, 0.03) 50%, transparent 52%),
            linear-gradient(-45deg, transparent 48%, rgba(16, 185, 129, 0.03) 50%, transparent 52%);
        background-size: 100px 100px;
        pointer-events: none;
        z-index: 1;
    }

    .trends-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 20px;
        position: relative;
        z-index: 2;
    }

    .page-header {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 50%, #f1f5f9 100%);
        color: #0f172a;
        text-align: center;
        margin-bottom: 40px;
        padding: 60px 40px;
        border-radius: 24px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        position: relative;
        overflow: hidden;
        border: 2px solid rgba(34, 197, 94, 0.1);
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, #22c55e, #16a34a, #15803d, #0f7a2a, #22c55e);
        animation: flow 4s ease-in-out infinite;
    }

    @keyframes flow {
        0%, 100% { transform: translateX(0); }
        50% { transform: translateX(10px); }
    }

    .page-title {
        font-size: 42px;
        font-weight: 700;
        margin-bottom: 16px;
        font-family: 'Segoe UI', sans-serif;
        letter-spacing: -0.5px;
        background: linear-gradient(135deg, #22c55e, #16a34a);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .page-subtitle {
        font-size: 16px;
        color: #64748b;
        margin-bottom: 30px;
        font-weight: 400;
        line-height: 1.6;
        max-width: 600px;
        margin: 0 auto;
    }

    .back-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        background: linear-gradient(135deg, #22c55e, #16a34a);
        color: white;
        text-decoration: none;
        border-radius: 12px;
        font-weight: 600;
        font-size: 14px;
        border: none;
        transition: all 0.3s ease;
        cursor: pointer;
        font-family: 'Segoe UI', sans-serif;
        box-shadow: 0 4px 15px rgba(34, 197, 94, 0.3);
    }

    .back-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(34, 197, 94, 0.4);
        background: linear-gradient(135deg, #16a34a, #15803d);
    }

    .trends-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 24px;
        margin-bottom: 40px;
    }

    .trend-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 32px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        border: 1px solid rgba(34, 197, 94, 0.1);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .trend-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #22c55e, #16a34a);
    }

    .trend-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
        border-color: rgba(34, 197, 94, 0.2);
    }

    .trend-icon {
        font-size: 32px;
        margin-bottom: 16px;
        display: block;
        color: #22c55e;
        background: linear-gradient(135deg, rgba(34, 197, 94, 0.1), rgba(34, 197, 94, 0.05));
        width: 64px;
        height: 64px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
    }

    .trend-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 12px;
        color: #0f172a;
        font-family: 'Segoe UI', sans-serif;
    }

    .trend-value {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 8px;
        color: #22c55e;
        font-family: 'Segoe UI', sans-serif;
        display: flex;
        align-items: baseline;
        gap: 8px;
    }

    .trend-value span {
        font-size: 14px;
        color: #64748b;
        font-weight: 400;
    }

    .trend-change {
        font-size: 14px;
        font-weight: 600;
        padding: 4px 12px;
        border-radius: 8px;
        display: inline-block;
        margin-bottom: 12px;
        font-family: 'Segoe UI', sans-serif;
    }

    .trend-change.positive {
        background: rgba(34, 197, 94, 0.1);
        color: #22c55e;
        border: 1px solid rgba(34, 197, 94, 0.2);
    }

    .trend-change.negative {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    .trend-description {
        font-size: 14px;
        color: #64748b;
        line-height: 1.6;
        font-family: 'Segoe UI', sans-serif;
    }

    .chart-section {
        background: #ffffff;
        border-radius: 16px;
        padding: 40px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        border: 1px solid rgba(34, 197, 94, 0.1);
        margin-bottom: 40px;
    }

    .chart-title {
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 32px;
        color: #0f172a;
        text-align: center;
        font-family: 'Segoe UI', sans-serif;
        border-bottom: 2px solid rgba(34, 197, 94, 0.1);
        padding-bottom: 16px;
    }

    .chart-container {
        background: #f8fafc;
        border-radius: 12px;
        padding: 40px;
        height: 400px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(34, 197, 94, 0.1);
        position: relative;
    }

    .chart-canvas {
        width: 100%;
        height: 100%;
        max-width: 100%;
        max-height: 100%;
    }

    .yearly-trends {
        background: #ffffff;
        border-radius: 16px;
        padding: 40px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        border: 1px solid rgba(34, 197, 94, 0.1);
    }

    .yearly-trends-title {
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 32px;
        color: #0f172a;
        text-align: center;
        font-family: 'Segoe UI', sans-serif;
        border-bottom: 2px solid rgba(34, 197, 94, 0.1);
        padding-bottom: 16px;
    }

    .year-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }

    .year-card {
        background: #f8fafc;
        border-radius: 12px;
        padding: 24px;
        text-align: center;
        border: 1px solid rgba(34, 197, 94, 0.1);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .year-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #22c55e, #16a34a);
    }

    .year-card:hover {
        transform: translateY(-4px);
        background: #ffffff;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        border-color: rgba(34, 197, 94, 0.2);
    }

    .year-label {
        font-size: 18px;
        font-weight: 600;
        color: #22c55e;
        margin-bottom: 16px;
        font-family: 'Segoe UI', sans-serif;
    }

    .year-stats {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .year-stat {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 14px;
        font-family: 'Segoe UI', sans-serif;
        padding: 8px 12px;
        background: rgba(34, 197, 94, 0.05);
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .year-stat:hover {
        background: rgba(34, 197, 94, 0.1);
        transform: translateX(4px);
    }

    .year-stat-label {
        color: #64748b;
        font-weight: 500;
    }

    .year-stat-value {
        color: #0f172a;
        font-weight: 600;
    }

    .sparkline {
        width: 100%;
        height: 40px;
        margin-top: 12px;
        border-radius: 6px;
        background: rgba(34, 197, 94, 0.05);
        position: relative;
        overflow: hidden;
    }

    .sparkline-line {
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, #22c55e, #16a34a);
        transform: translateY(-50%);
    }

    .metric-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        background: rgba(34, 197, 94, 0.1);
        color: #22c55e;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        font-family: 'Segoe UI', sans-serif;
        margin-top: 8px;
    }

    .trend-indicator {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 12px;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 4px;
    }

    .trend-up {
        background: rgba(34, 197, 94, 0.1);
        color: #22c55e;
    }

    .trend-down {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }

    .trend-neutral {
        background: rgba(245, 158, 11, 0.1);
        color: #f59e0b;
    }
</style>

<div class="trends-container">
    <div class="page-header">
        <h1 class="page-title">📈 Research Trends Analysis</h1>
        <p class="page-subtitle">Comprehensive analysis of research performance trends and growth patterns over time</p>
        <button class="back-button" onclick="window.close()">
            <span>←</span>
            <span>Back to Modal</span>
        </button>
    </div>

    <div class="trends-grid">
        <div class="trend-card">
            <div class="trend-icon">📊</div>
            <h3 class="trend-title">Research Growth</h3>
            <div class="trend-value">
                <span>+23.8%</span>
                <span class="trend-indicator trend-up">↑ 2.5%</span>
            </div>
            <div class="trend-change positive">↑ Year-over-Year</div>
            <p class="trend-description">Steady increase in research output with consistent quality improvements</p>
        </div>

        <div class="trend-card">
            <div class="trend-icon">🎯</div>
            <h3 class="trend-title">SDG Alignment</h3>
            <div class="trend-value">
                <span>+31.2%</span>
                <span class="trend-indicator trend-up">↑ 4.8%</span>
            </div>
            <div class="trend-change positive">↑ Alignment Rate</div>
            <p class="trend-description">Growing focus on sustainable development goals across all research areas</p>
        </div>

        <div class="trend-card">
            <div class="trend-icon">💰</div>
            <h3 class="trend-title">Funding Growth</h3>
            <div class="trend-value">+32.5%</div>
            <div class="trend-change positive">↑ Investment</div>
            <p class="trend-description">Increased research funding supporting innovative projects and initiatives</p>
        </div>

        <div class="trend-card">
            <div class="trend-icon">📚</div>
            <h3 class="trend-title">Publication Rate</h3>
            <div class="trend-value">
                <span>+18.5%</span>
                <span class="trend-indicator trend-up">↑ 1.2%</span>
            </div>
            <div class="trend-change positive">↑ Output</div>
            <p class="trend-description">Higher publication rate in peer-reviewed journals and conferences</p>
        </div>

        <div class="trend-card">
            <div class="trend-icon">🏆</div>
            <h3 class="trend-title">Success Rate</h3>
            <div class="trend-value">71.5%</div>
            <div class="trend-change positive">↑ Completion</div>
            <p class="trend-description">High project completion rate demonstrating effective research management</p>
        </div>

        <div class="trend-card">
            <div class="trend-icon">🌍</div>
            <h3 class="trend-title">Global Impact</h3>
            <div class="trend-value">
                <span>+45.7%</span>
                <span class="trend-indicator trend-up">↑ 6.3%</span>
            </div>
            <div class="trend-change positive">↑ Reach</div>
            <p class="trend-description">Expanding international collaboration and research impact globally</p>
        </div>
    </div>

    <div class="chart-section">
        <h2 class="chart-title">📊 5-Year Research Performance Trends</h2>
        <div class="chart-container">
            <canvas id="trendsChart" class="chart-canvas"></canvas>
        </div>
    </div>

    <div class="yearly-trends">
        <h2 class="yearly-trends-title">📅 Year-by-Year Performance</h2>
        <div class="year-grid">
            <div class="year-card">
                <div class="year-label">2019</div>
                <div class="year-stats">
                    <div class="year-stat">
                        <span class="year-stat-label">Projects</span>
                        <span class="year-stat-value">856</span>
                    </div>
                    <div class="year-stat">
                        <span class="year-stat-label">Publications</span>
                        <span class="year-stat-value">89</span>
                    </div>
                    <div class="year-stat">
                        <span class="year-stat-label">Funding</span>
                        <span class="year-stat-value">₱23.5M</span>
                    </div>
                    <div class="year-stat">
                        <span class="year-stat-label">Success Rate</span>
                        <span class="year-stat-value">68.2%</span>
                    </div>
                </div>
                <div class="sparkline">
                    <div class="sparkline-line"></div>
                </div>
                <div class="metric-badge">
                    <span>📈</span>
                    <span>Baseline Year</span>
                </div>
            </div>
            <div class="year-card">
                <div class="year-label">2020</div>
                <div class="year-stats">
                    <div class="year-stat">
                        <span class="year-stat-label">Projects</span>
                        <span class="year-stat-value">923</span>
                    </div>
                    <div class="year-stat">
                        <span class="year-stat-label">Publications</span>
                        <span class="year-stat-value">102</span>
                    </div>
                    <div class="year-stat">
                        <span class="year-stat-label">Funding</span>
                        <span class="year-stat-value">₱28.2M</span>
                    </div>
                    <div class="year-stat">
                        <span class="year-stat-label">Success Rate</span>
                        <span class="year-stat-value">69.8%</span>
                    </div>
                </div>
                <div class="sparkline">
                    <div class="sparkline-line"></div>
                </div>
                <div class="metric-badge">
                    <span>📈</span>
                    <span>+7.9% Growth</span>
                </div>
            </div>
            <div class="year-card">
                <div class="year-label">2021</div>
                <div class="year-stats">
                    <div class="year-stat">
                        <span class="year-stat-label">Projects</span>
                        <span class="year-stat-value">1,012</span>
                    </div>
                    <div class="year-stat">
                        <span class="year-stat-label">Publications</span>
                        <span class="year-stat-value">118</span>
                    </div>
                    <div class="year-stat">
                        <span class="year-stat-label">Funding</span>
                        <span class="year-stat-value">₱32.1M</span>
                    </div>
                    <div class="year-stat">
                        <span class="year-stat-label">Success Rate</span>
                        <span class="year-stat-value">70.5%</span>
                    </div>
                </div>
                <div class="sparkline">
                    <div class="sparkline-line"></div>
                </div>
                <div class="metric-badge">
                    <span>📈</span>
                    <span>+9.6% Growth</span>
                </div>
            </div>
            <div class="year-card">
                <div class="year-label">2022</div>
                <div class="year-stats">
                    <div class="year-stat">
                        <span class="year-stat-label">Projects</span>
                        <span class="year-stat-value">1,145</span>
                    </div>
                    <div class="year-stat">
                        <span class="year-stat-label">Publications</span>
                        <span class="year-stat-value">135</span>
                    </div>
                    <div class="year-stat">
                        <span class="year-stat-label">Funding</span>
                        <span class="year-stat-value">₱38.7M</span>
                    </div>
                    <div class="year-stat">
                        <span class="year-stat-label">Success Rate</span>
                        <span class="year-stat-value">71.2%</span>
                    </div>
                </div>
                <div class="sparkline">
                    <div class="sparkline-line"></div>
                </div>
                <div class="metric-badge">
                    <span>📈</span>
                    <span>+13.1% Growth</span>
                </div>
            </div>
            <div class="year-card">
                <div class="year-label">2023</div>
                <div class="year-stats">
                    <div class="year-stat">
                        <span class="year-stat-label">Projects</span>
                        <span class="year-stat-value">1,247</span>
                    </div>
                    <div class="year-stat">
                        <span class="year-stat-label">Publications</span>
                        <span class="year-stat-value">156</span>
                    </div>
                    <div class="year-stat">
                        <span class="year-stat-label">Funding</span>
                        <span class="year-stat-value">₱45.2M</span>
                    </div>
                    <div class="year-stat">
                        <span class="year-stat-label">Success Rate</span>
                        <span class="year-stat-value">71.5%</span>
                    </div>
                </div>
                <div class="sparkline">
                    <div class="sparkline-line"></div>
                </div>
                <div class="metric-badge">
                    <span>📈</span>
                    <span>+8.9% Growth</span>
                </div>
            </div>
            <div class="year-card">
                <div class="year-label">2024</div>
                <div class="year-stats">
                    <div class="year-stat">
                        <span class="year-stat-label">Projects</span>
                        <span class="year-stat-value">1,423</span>
                    </div>
                    <div class="year-stat">
                        <span class="year-stat-label">Publications</span>
                        <span class="year-stat-value">189</span>
                    </div>
                    <div class="year-stat">
                        <span class="year-stat-label">Funding</span>
                        <span class="year-stat-value">₱52.8M</span>
                    </div>
                    <div class="year-stat">
                        <span class="year-stat-label">Success Rate</span>
                        <span class="year-stat-value">73.1%</span>
                    </div>
                </div>
                <div class="sparkline">
                    <div class="sparkline-line"></div>
                </div>
                <div class="metric-badge">
                    <span>📈</span>
                    <span>+14.1% Growth</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Initialize Trends Chart
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('trendsChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['2019', '2020', '2021', '2022', '2023', '2024'],
                    datasets: [{
                        label: 'Research Projects',
                        data: [856, 923, 1012, 1145, 1247, 1423],
                        backgroundColor: 'rgba(34, 197, 94, 0.8)',
                        borderColor: '#22c55e',
                        borderWidth: 2,
                        borderRadius: 8
                    }, {
                        label: 'Publications',
                        data: [89, 102, 118, 135, 156, 189],
                        backgroundColor: 'rgba(16, 185, 129, 0.8)',
                        borderColor: '#10b981',
                        borderWidth: 2,
                        borderRadius: 8
                    }, {
                        label: 'Success Rate (%)',
                        data: [68.2, 69.8, 70.5, 71.2, 71.5, 73.1],
                        backgroundColor: 'rgba(21, 128, 61, 0.8)',
                        borderColor: '#15803d',
                        borderWidth: 2,
                        borderRadius: 8,
                        yAxisID: 'y1'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                color: '#0f172a',
                                font: {
                                    family: 'Segoe UI',
                                    size: 12,
                                    weight: '600'
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(255, 255, 255, 0.95)',
                            titleColor: '#0f172a',
                            bodyColor: '#64748b',
                            borderColor: 'rgba(34, 197, 94, 0.3)',
                            borderWidth: 1
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)',
                                borderColor: 'rgba(0, 0, 0, 0.1)'
                            },
                            ticks: {
                                color: '#64748b'
                            }
                        },
                        y: {
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)',
                                borderColor: 'rgba(0, 0, 0, 0.1)'
                            },
                            ticks: {
                                color: '#64748b'
                            }
                        },
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            grid: {
                                drawOnChartArea: false,
                            },
                            ticks: {
                                color: '#64748b'
                            }
                        }
                    }
                }
            });
        }

        // Animate sparklines
        setTimeout(() => {
            const sparklines = document.querySelectorAll('.sparkline-line');
            sparklines.forEach((line, index) => {
                const width = 100;
                line.style.width = '0%';
                setTimeout(() => {
                    line.style.width = width + '%';
                    line.style.transition = 'width 1s ease-out';
                }, index * 200);
            });
        }, 500);

        // Add hover effects to year cards
        const yearCards = document.querySelectorAll('.year-card');
        yearCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-8px) scale(1.02)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(-4px) scale(1)';
            });
        });
    });
</script>

<?php include '../footer.php'; ?>
