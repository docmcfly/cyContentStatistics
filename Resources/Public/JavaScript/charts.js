/**
 *
 * This file is part of the "Content statistics" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * (c) 2025-2026 C. Gogolin <service@cylancer.net>
 *
 */

(function () {
    'use strict';

    function increaseBrightness(hex, percent) {
        // strip the leading # if it's there
        hex = String(hex).replace(/^\s*#|\s*$/g, '');

        // convert 3 char codes --> 6, e.g. `E0F` --> `EE00FF`
        if (hex.length === 3) {
            hex = hex.replace(/(.)/g, '$1$1');
        }

        const r = parseInt(hex.substr(0, 2), 16),
            g = parseInt(hex.substr(2, 2), 16),
            b = parseInt(hex.substr(4, 2), 16);

        return '#' +
            ((0 | (1 << 8) + r + (256 - r) * percent / 100).toString(16)).substr(1) +
            ((0 | (1 << 8) + g + (256 - g) * percent / 100).toString(16)).substr(1) +
            ((0 | (1 << 8) + b + (256 - b) * percent / 100).toString(16)).substr(1);
    }

    function countMatches(text, rule) {
        try {
            const matches = text.match(new RegExp(rule, 'g'));
            return matches ? matches.length : 0;
        } catch (e) {
            console.warn('cy_content_statistics: invalid regular expression "' + rule + '"', e);
            return 0;
        }
    }

    function drawChart(container, config, text) {
        let data = config.categories.map(c => countMatches(text, c.rule));
        let labels = config.categories.map(c => c.title);
        let borderColors = config.categories.map(c => c.color);
        let backgroundColors = config.categories.map(c => increaseBrightness(c.color, 50));

        if (config.hideZeroValues) {
            const keep = data.map(value => value !== 0);
            data = data.filter((_, i) => keep[i]);
            labels = labels.filter((_, i) => keep[i]);
            borderColors = borderColors.filter((_, i) => keep[i]);
            backgroundColors = backgroundColors.filter((_, i) => keep[i]);
        }

        const sum = data.reduce((acc, v) => acc + v, 0);

        // The FlexForm value "polar" is called "polarArea" in Chart.js
        const type = config.chartType === 'polar' ? 'polarArea' : config.chartType;
        // Only bar and line charts have a cartesian y axis; the others use a radial axis
        const hasYAxis = type === 'bar' || type === 'line';

        if (config.maxHeight > 0) {
            // Chart.js needs a positioned container with a height when maintainAspectRatio is off
            container.style.position = 'relative';
            container.style.height = config.maxHeight + 'px';
        }

        new Chart(container.querySelector('canvas'), {
            type: type,
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    borderWidth: 2,
                    borderColor: borderColors,
                    backgroundColor: backgroundColors,
                }]
            },
            options: {
                maintainAspectRatio: config.maxHeight === 0,
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                const value = context.parsed.y ?? context.parsed.r ?? context.parsed;
                                return config.summaryText === ''
                                    ? String(value)
                                    : value + ' ' + config.summaryText.replace('{summary}', sum);
                            }
                        }
                    }
                },
                scales: hasYAxis && data.length > 0 ? {
                    y: {
                        suggestedMax: Math.max(...data) * 1.05,
                    }
                } : {}
            }
        });
    }

    function init() {
        const charts = [];
        document.querySelectorAll('.cy-content-statistics-chart[data-config]').forEach(container => {
            try {
                charts.push({ container: container, config: JSON.parse(container.dataset.config) });
            } catch (e) {
                console.warn('cy_content_statistics: invalid configuration', e);
            }
            // Remove the configuration before reading the page, so that it is not counted itself
            container.removeAttribute('data-config');
        });
        if (charts.length === 0 || typeof Chart === 'undefined') {
            return;
        }

        const text = document.body.innerHTML
            .replace(/[\r\n]+/g, '')
            .replace(/\s{2,}/g, ' ')
            .replace(/<script\b[^>]*>[\s\S]*?<\/script>/gi, '');

        charts.forEach(c => drawChart(c.container, c.config, text));
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
