import { mkdirSync, writeFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const outputDir = dirname(fileURLToPath(import.meta.url));
mkdirSync(outputDir, { recursive: true });

const C = {
  ink: '#101416', panel: '#1B2226', line: '#334047', muted: '#9CA8AC',
  concrete: '#F2F1EB', white: '#FFFFFF', lime: '#D9FF38', cyan: '#10B9D6',
  pink: '#E84A7F', green: '#39C987', amber: '#FFB84D', red: '#FF6B6B',
};

const esc = (value) => String(value).replace(/[&<>"']/g, (char) => ({
  '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&apos;',
}[char]));

const rect = (x, y, w, h, fill, radius = 12, stroke = 'none', sw = 1) =>
  `<rect x="${x}" y="${y}" width="${w}" height="${h}" rx="${radius}" fill="${fill}" stroke="${stroke}" stroke-width="${sw}"/>`;
const line = (x1, y1, x2, y2, color = C.line, sw = 2, dash = '') =>
  `<line x1="${x1}" y1="${y1}" x2="${x2}" y2="${y2}" stroke="${color}" stroke-width="${sw}"${dash ? ` stroke-dasharray="${dash}"` : ''}/>`;
const circle = (cx, cy, r, fill, stroke = 'none', sw = 1) =>
  `<circle cx="${cx}" cy="${cy}" r="${r}" fill="${fill}" stroke="${stroke}" stroke-width="${sw}"/>`;
const text = (x, y, value, size = 18, color = C.concrete, weight = 500, anchor = 'start') =>
  `<text x="${x}" y="${y}" font-family="Inter,Segoe UI,Arial,sans-serif" font-size="${size}" font-weight="${weight}" fill="${color}" text-anchor="${anchor}">${esc(value)}</text>`;
const pill = (x, y, value, fill = C.lime, color = C.ink, width = 150) =>
  `${rect(x, y, width, 34, fill, 17)}${text(x + width / 2, y + 23, value, 14, color, 800, 'middle')}`;
const arrow = (x1, y1, x2, y2, color = C.lime) =>
  `<path d="M${x1} ${y1} L${x2} ${y2}" stroke="${color}" stroke-width="4" fill="none" marker-end="url(#arrow)"/>`;
const cursor = (x, y) => `<path d="M${x} ${y} l0 32 9 -8 7 15 7 -4 -7 -14 13 -1 z" fill="${C.white}" stroke="${C.ink}" stroke-width="2"/>`;
const check = (x, y, color = C.green) => `${circle(x, y, 13, color)}<path d="M${x-6} ${y} l4 5 9 -11" stroke="${C.ink}" stroke-width="3" fill="none"/>`;
const number = (x, y, n) => `${circle(x, y, 22, C.lime)}${text(x, y + 7, n, 19, C.ink, 900, 'middle')}`;
const button = (x, y, label, width = 145, fill = C.pink) => `${rect(x, y, width, 42, fill, 7)}${text(x + width / 2, y + 27, label, 15, C.white, 750, 'middle')}`;
const browser = (body, title = 'WordPress Dashboard') => `
  ${rect(46, 112, 1108, 510, C.white, 15)}
  ${rect(46, 112, 1108, 52, '#E7E9EA', 15)}
  ${rect(46, 150, 1108, 14, '#E7E9EA', 0)}
  ${circle(72, 138, 6, C.red)}${circle(92, 138, 6, C.amber)}${circle(112, 138, 6, C.green)}
  ${rect(155, 125, 690, 26, C.white, 13)}${text(175, 144, title, 13, '#607077', 600)}
  ${body}`;
const adminSidebar = (active) => {
  const items = ['Dashboard', 'Pages', 'Templates', 'Appearance', 'Plugins', 'Settings'];
  return `${rect(46, 164, 194, 458, '#1D2327', 0)}${text(72, 201, 'W', 22, C.white, 900)}${items.map((item, i) => {
    const y = 235 + i * 54;
    const isActive = item === active;
    return `${isActive ? rect(55, y - 26, 176, 40, '#3858E9', 5) : ''}${circle(75, y - 6, 7, isActive ? C.white : '#839097')}${text(94, y, item, 15, isActive ? C.white : '#C3C4C7', isActive ? 750 : 500)}`;
  }).join('')}`;
};
const editorFrame = (panel, canvas, mobile = false) => `
  ${rect(46, 112, 1108, 510, '#EBECEE', 15)}
  ${rect(46, 112, 1108, 54, '#FFFFFF', 15)}${rect(46, 150, 1108, 16, '#FFFFFF', 0)}
  ${circle(76, 139, 19, C.pink)}${text(76, 146, 'E', 18, C.white, 900, 'middle')}
  ${text(112, 145, 'MEBS Construction — Elementor', 16, C.ink, 750)}
  ${pill(951, 122, 'Publish', C.pink, C.white, 134)}
  ${rect(46, 166, 330, 456, '#FFFFFF', 0)}${panel}
  ${rect(396, 184, 730, 418, '#D5D8DC', 8)}
  ${mobile ? `${rect(626, 202, 270, 382, C.white, 14)}${canvas}` : `${rect(416, 202, 690, 382, C.white, 3)}${canvas}`}`;

const frame = (title, subtitle, body) => `<?xml version="1.0" encoding="UTF-8"?>
<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="675" viewBox="0 0 1200 675" role="img" aria-labelledby="title desc">
  <title id="title">${esc(title)}</title><desc id="desc">${esc(subtitle)}</desc>
  <defs><marker id="arrow" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="7" markerHeight="7" orient="auto-start-reverse"><path d="M0 0 L10 5 L0 10 z" fill="${C.lime}"/></marker><filter id="shadow"><feDropShadow dx="0" dy="8" stdDeviation="12" flood-opacity=".22"/></filter></defs>
  ${rect(0, 0, 1200, 675, C.ink, 0)}
  <path d="M0 0 H1200 V72 C950 40 775 98 520 66 C300 39 180 93 0 60 Z" fill="#182024"/>
  ${text(46, 55, title, 28, C.white, 850)}${text(46, 88, subtitle, 16, C.muted, 500)}
  <g filter="url(#shadow)">${body}</g>
  ${pill(1004, 19, 'MEBS GUIDE', C.lime, C.ink, 150)}
  ${text(1154, 650, 'Illustrated guide • not an exact Elementor screenshot', 11, '#77858A', 500, 'end')}
</svg>`;

const scenes = [
  ['01-install-elementor.svg', '1. Install Elementor', 'Plugins → Add New Plugin → search → install → activate', () => browser(`
    ${adminSidebar('Plugins')}${text(278, 213, 'Add Plugins', 26, C.ink, 800)}
    ${rect(785, 187, 310, 44, C.white, 6, '#A7AAAD')}${text(806, 216, 'Elementor Website Builder', 16, '#56646A')}
    ${rect(278, 264, 786, 226, '#F7F8F8', 8, '#DCDCDE')}${rect(304, 291, 88, 88, C.pink, 10)}${text(348, 348, 'E', 48, C.white, 900, 'middle')}
    ${text(420, 315, 'Elementor Website Builder', 24, C.ink, 800)}${text(420, 348, 'Drag-and-drop visual page builder', 16, '#5E6B70')}
    ${button(850, 302, 'Install Now', 160, '#3858E9')}${button(850, 360, 'Activate', 160, C.green)}
    ${arrow(760, 326, 839, 326)}${cursor(995, 377)}`),
  ],
  ['02-open-page.svg', '2. Open a Page in Elementor', 'Pages → choose a page → Edit with Elementor', () => browser(`
    ${adminSidebar('Pages')}${text(278, 213, 'Pages', 26, C.ink, 800)}${button(365, 184, 'Add New Page', 140, '#3858E9')}
    ${['Home', 'About', 'Services', 'Projects', 'Contact'].map((name, i) => {
      const y = 272 + i * 62;
      return `${rect(278, y - 34, 790, 54, i === 0 ? '#F0F6FC' : C.white, 0, '#DCDCDE')}${text(304, y, name, 17, '#2271B1', 750)}${i === 0 ? text(464, y, 'Edit  |  Edit with Elementor  |  View', 14, '#2271B1', 500) : ''}`;
    }).join('')}${arrow(760, 238, 604, 267)}${cursor(603, 274)}`),
  ],
  ['03-page-layout.svg', '3. Choose the Right Page Layout', 'For MEBS, Elementor Full Width is the usual starting point', () => editorFrame(`
    ${text(72, 210, 'Page Settings', 22, C.ink, 800)}${text(72, 254, 'Page Layout', 14, '#5F6B70', 700)}
    ${rect(72, 270, 278, 44, C.white, 5, '#A7AAAD')}${text(88, 298, 'Elementor Full Width', 15, C.ink, 650)}${text(328, 298, '⌄', 20, C.ink, 700, 'middle')}
    ${rect(72, 318, 278, 116, C.white, 5, '#A7AAAD')}${text(88, 346, 'Default', 14, C.ink)}${rect(82, 356, 258, 32, '#EAF3FF', 3)}${text(88, 378, 'Elementor Full Width', 14, '#3858E9', 750)}${text(88, 416, 'Elementor Canvas', 14, C.ink)}
    ${text(72, 478, '✓ Keeps the MEBS header/footer', 14, '#258A58', 700)}${text(72, 508, '✓ Makes content full width', 14, '#258A58', 700)}`,
    `${rect(416, 202, 690, 54, C.ink, 0)}${text(448, 236, 'MEBS', 18, C.lime, 900)}${text(1016, 236, 'MENU', 13, C.white, 700)}
    ${rect(444, 288, 634, 210, C.ink, 3)}${text(475, 345, 'BUILD WITH', 18, C.lime, 800)}${text(475, 390, 'CONFIDENCE.', 42, C.white, 900)}${button(475, 425, 'START A PROJECT', 180, C.lime)}
    ${rect(416, 530, 690, 54, C.ink, 0)}${text(448, 563, 'MEBS footer remains visible', 14, '#C7D0D3', 600)}`),
  ],
  ['04-editor-anatomy.svg', '4. Know the Elementor Editor', 'Widget panel on the left; live page canvas on the right', () => editorFrame(`
    ${text(72, 208, 'Elements', 21, C.ink, 800)}${rect(72, 228, 278, 38, '#F0F1F2', 6)}${text(92, 253, 'Search Widget…', 14, '#7A858A')}
    ${['Container', 'Heading', 'Image', 'Text Editor', 'Button', 'Icon'].map((name, i) => {
      const x = 72 + (i % 2) * 140, y = 288 + Math.floor(i / 2) * 94;
      return `${rect(x, y, 126, 76, C.white, 7, '#D5D8DC')}${circle(x + 63, y + 27, 12, i === 0 ? C.lime : C.pink)}${text(x + 63, y + 61, name, 13, C.ink, 650, 'middle')}`;
    }).join('')}`,
    `${rect(416, 202, 690, 62, C.ink, 0)}${text(445, 239, 'MEBS CONSTRUCTION', 17, C.white, 800)}
    ${rect(442, 298, 638, 180, '#222C31', 4)}${text(470, 354, 'PAGE CANVAS', 16, C.lime, 800)}${text(470, 402, 'Click an element to edit it', 30, C.white, 800)}
    ${rect(442, 500, 196, 55, '#F2F1EB', 4)}${rect(658, 500, 196, 55, '#F2F1EB', 4)}${rect(874, 500, 206, 55, '#F2F1EB', 4)}
    ${arrow(349, 330, 455, 330)}${cursor(630, 395)}`),
  ],
  ['05-add-container.svg', '5. Build the Page with Containers', 'Start with structure: container → direction → width → spacing', () => editorFrame(`
    ${text(72, 208, 'Edit Container', 21, C.ink, 800)}${pill(72, 228, 'Layout', C.pink, C.white, 84)}${text(72, 290, 'Direction', 14, '#5F6B70', 700)}
    ${['→', '↓', '←', '↑'].map((v, i) => `${rect(72 + i * 66, 306, 54, 42, i === 1 ? '#FDE8EF' : C.white, 5, i === 1 ? C.pink : '#D5D8DC')}${text(99 + i * 66, 334, v, 20, i === 1 ? C.pink : C.ink, 800, 'middle')}`).join('')}
    ${text(72, 390, 'Content Width', 14, '#5F6B70', 700)}${rect(72, 406, 278, 42, C.white, 5, '#D5D8DC')}${text(88, 433, 'Boxed • 1200 px', 14, C.ink, 650)}
    ${text(72, 484, 'Min Height', 14, '#5F6B70', 700)}${rect(72, 500, 278, 42, C.white, 5, '#D5D8DC')}${text(88, 527, '70 VH', 14, C.ink, 650)}`,
    `${rect(445, 232, 632, 318, '#182126', 3, C.lime, 3)}${text(761, 279, 'HERO CONTAINER', 15, C.lime, 800, 'middle')}
    ${rect(478, 310, 274, 190, '#253138', 3, '#516169')}${text(615, 410, 'TEXT', 24, C.white, 800, 'middle')}
    ${rect(774, 310, 270, 190, '#253138', 3, '#516169')}${text(909, 410, 'IMAGE', 24, C.white, 800, 'middle')}
    ${line(761, 300, 761, 516, C.lime, 2, '6 6')}`),
  ],
  ['06-add-widgets.svg', '6. Add and Arrange Widgets', 'Drag Heading, Text, Image, Button, and Icon widgets into containers', () => editorFrame(`
    ${text(72, 208, 'Elements', 21, C.ink, 800)}${['Heading', 'Text Editor', 'Image', 'Button'].map((name, i) => {
      const x = 72 + (i % 2) * 140, y = 244 + Math.floor(i / 2) * 104;
      return `${rect(x, y, 126, 84, C.white, 7, i === 0 ? C.pink : '#D5D8DC', i === 0 ? 3 : 1)}${circle(x + 63, y + 30, 13, C.pink)}${text(x + 63, y + 67, name, 13, C.ink, 700, 'middle')}`;
    }).join('')}${text(72, 492, 'Tip: use Navigator for', 14, '#5F6B70')}${text(72, 515, 'deeply nested containers.', 14, '#5F6B70')}`,
    `${rect(448, 230, 626, 310, '#172126', 3)}${text(480, 281, 'QUALITY CONSTRUCTION', 14, C.lime, 800)}${text(480, 334, 'WE BUILD', 42, C.white, 900)}${text(480, 379, 'WHAT LASTS.', 42, C.white, 900)}${text(480, 419, 'Engineering and architectural experience', 16, '#BCC8CC')}${button(480, 456, 'GET A QUOTE', 155, C.lime)}
    ${rect(815, 266, 215, 225, '#313F45', 6)}${text(922, 386, 'PROJECT', 22, '#AEBABD', 800, 'middle')}${arrow(200, 273, 469, 297)}${cursor(461, 289)}`),
  ],
  ['07-style-controls.svg', '7. Edit Content, Style, and Spacing', 'Use Content first, Style second, Advanced for spacing and responsive rules', () => editorFrame(`
    ${text(72, 205, 'Edit Heading', 21, C.ink, 800)}
    ${['Content', 'Style', 'Advanced'].map((name, i) => `${text(104 + i * 92, 247, name, 13, i === 1 ? C.pink : '#657278', i === 1 ? 800 : 600, 'middle')}${i === 1 ? rect(71 + i * 92, 258, 68, 3, C.pink, 0) : ''}`).join('')}
    ${text(72, 302, 'Text Color', 14, '#5F6B70', 700)}${circle(326, 296, 13, C.lime, '#A7AAAD')}
    ${text(72, 354, 'Typography', 14, '#5F6B70', 700)}${rect(72, 370, 278, 42, C.white, 5, '#D5D8DC')}${text(88, 397, '48 px / 900 / 0.02 em', 14, C.ink)}
    ${text(72, 454, 'Margin / Padding', 14, '#5F6B70', 700)}${rect(72, 470, 278, 72, '#F5F6F7', 5, '#D5D8DC')}${text(211, 514, 'ADVANCED', 14, '#677379', 800, 'middle')}`,
    `${rect(446, 235, 632, 288, C.ink, 4)}${text(480, 294, 'BUILT FOR CEBU', 16, C.lime, 800)}${text(480, 355, 'STRONG SPACES.', 48, C.white, 900)}${text(480, 405, 'Clear planning. Solid execution.', 19, '#BEC9CC')}${rect(469, 316, 505, 60, 'none', 2, C.pink, 2)}${pill(882, 306, 'Selected heading', C.pink, C.white, 164)}${cursor(965, 363)}`),
  ],
  ['08-homepage-map.svg', '8. Recommended MEBS Homepage Structure', 'Build a clear conversion path from promise to proof to contact', () => `
    ${rect(46, 112, 1108, 510, '#E8EBEC', 15)}
    ${['Hero + primary CTA', 'Trust metrics', 'Services', 'Featured projects', 'Process', 'Testimonials', 'Service areas', 'Closing CTA'].map((name, i) => {
      const x = 118 + (i % 4) * 263, y = 178 + Math.floor(i / 4) * 220;
      const color = [C.ink, C.lime, C.cyan, '#263238', '#263238', C.cyan, C.lime, C.ink][i];
      const fg = [C.white, C.ink, C.ink, C.white, C.white, C.ink, C.ink, C.white][i];
      return `${number(x - 35, y + 28, i + 1)}${rect(x, y, 210, 148, color, 10)}${text(x + 20, y + 42, name, 16, fg, 800)}${line(x + 20, y + 62, x + 188, y + 62, fg, 2)}${rect(x + 20, y + 82, 120, 10, fg, 5)}${rect(x + 20, y + 103, 160, 8, fg, 4)}${rect(x + 20, y + 120, 90, 8, fg, 4)}${i < 3 ? arrow(x + 215, y + 75, x + 250, y + 75) : ''}`;
    }).join('')}
    ${text(600, 365, 'Scroll', 14, '#647177', 800, 'middle')}${arrow(600, 335, 600, 392)}`,
  ],
  ['09-global-colors.svg', '9. Set MEBS Global Colors', 'Site Settings → Global Colors keeps every page on brand', () => editorFrame(`
    ${text(72, 205, 'Global Colors', 21, C.ink, 800)}
    ${[['Ink', C.ink, '#101416'], ['Concrete', C.concrete, '#F2F1EB'], ['Lime', C.lime, '#D9FF38'], ['Blueprint', C.cyan, '#10B9D6'], ['White', C.white, '#FFFFFF']].map(([name, color, hex], i) => {
      const y = 244 + i * 60;
      return `${rect(72, y, 278, 48, '#F7F8F8', 5, '#D5D8DC')}${circle(98, y + 24, 14, color, '#A7AAAD')}${text(124, y + 21, name, 14, C.ink, 750)}${text(124, y + 39, hex, 12, '#6B777C')}`;
    }).join('')}`,
    `${rect(448, 230, 626, 76, C.ink, 4)}${text(478, 276, 'MEBS CONSTRUCTION', 20, C.white, 900)}
    ${rect(448, 324, 300, 190, C.lime, 4)}${text(474, 374, 'LIME CTA', 22, C.ink, 900)}${rect(772, 324, 302, 190, C.cyan, 4)}${text(798, 374, 'BLUEPRINT', 22, C.ink, 900)}
    ${text(474, 420, 'Use colors consistently', 15, C.ink)}${text(798, 420, 'for visual recognition', 15, C.ink)}`),
  ],
  ['10-global-fonts.svg', '10. Set Global Typography', 'Use a strong system-font hierarchy for speed and consistency', () => editorFrame(`
    ${text(72, 205, 'Global Fonts', 21, C.ink, 800)}
    ${[['Primary', 'Segoe UI • 800'], ['Secondary', 'Arial • 700'], ['Text', 'Segoe UI • 400'], ['Accent', 'Segoe UI • 800']].map(([name, spec], i) => {
      const y = 250 + i * 72;
      return `${text(72, y, name, 14, '#5F6B70', 700)}${rect(72, y + 10, 278, 38, C.white, 5, '#D5D8DC')}${text(88, y + 35, spec, 14, C.ink, 650)}`;
    }).join('')}`,
    `${text(460, 282, 'PROJECT PLANNING', 14, C.lime, 800)}${text(460, 349, 'BUILT WITH', 54, C.ink, 900)}${text(460, 405, 'PRECISION.', 54, C.ink, 900)}${text(460, 454, 'A readable body paragraph supports the headline', 17, '#536168', 400)}${text(460, 481, 'with a comfortable line height and shorter measure.', 17, '#536168', 400)}${button(460, 508, 'REQUEST A QUOTE', 185, C.ink)}`),
  ],
  ['11-responsive.svg', '11. Tune Tablet and Mobile Views', 'Use the device switcher; adjust widths, gaps, type, and order per breakpoint', () => editorFrame(`
    ${text(72, 205, 'Responsive Settings', 21, C.ink, 800)}${pill(72, 232, 'Mobile', C.pink, C.white, 92)}
    ${text(72, 292, 'Heading size', 14, '#5F6B70', 700)}${rect(72, 308, 278, 42, C.white, 5, '#D5D8DC')}${text(88, 336, '38 px', 14, C.ink, 650)}
    ${text(72, 386, 'Container direction', 14, '#5F6B70', 700)}${rect(72, 402, 278, 42, C.white, 5, '#D5D8DC')}${text(88, 430, 'Column ↓', 14, C.ink, 650)}
    ${text(72, 480, 'Horizontal padding', 14, '#5F6B70', 700)}${rect(72, 496, 278, 42, C.white, 5, '#D5D8DC')}${text(88, 524, '20 px', 14, C.ink, 650)}`,
    `${rect(626, 202, 270, 54, C.ink, 0)}${text(646, 235, 'MEBS', 16, C.lime, 900)}${text(868, 235, '☰', 20, C.white, 800, 'middle')}
    ${rect(644, 278, 234, 270, '#172126', 4)}${text(664, 320, 'BUILD BETTER', 13, C.lime, 800)}${text(664, 363, 'STRONG', 34, C.white, 900)}${text(664, 400, 'SPACES.', 34, C.white, 900)}${text(664, 434, 'Mobile copy wraps', 14, '#BBC6C9')}${button(664, 462, 'GET A QUOTE', 150, C.lime)}${pill(926, 210, '390 px', C.cyan, C.ink, 100)}`, true),
  ],
  ['12-theme-builder.svg', '12. Elementor Pro: Open Theme Builder', 'Templates → Theme Builder controls site-wide parts', () => browser(`
    ${adminSidebar('Templates')}${text(278, 213, 'Theme Builder', 26, C.ink, 800)}${text(278, 244, 'Create reusable templates for your whole site.', 15, '#647177')}
    ${[['Header', 'Top navigation'], ['Footer', 'Site-wide footer'], ['Single', 'Posts and pages'], ['Archive', 'Project/service lists'], ['404 Page', 'Not-found screen']].map(([name, sub], i) => {
      const x = 278 + (i % 3) * 260, y = 278 + Math.floor(i / 3) * 146;
      return `${rect(x, y, 232, 116, C.white, 7, '#D5D8DC')}${circle(x + 30, y + 32, 15, i < 2 ? C.lime : C.cyan)}${text(x + 56, y + 37, name, 17, C.ink, 800)}${text(x + 22, y + 75, sub, 13, '#68757A')}${text(x + 22, y + 99, '+ Add New', 13, '#3858E9', 700)}`;
    }).join('')}`),
  ],
  ['13-display-conditions.svg', '13. Publish Theme Builder Conditions', 'Apply templates only where intended to avoid duplicate headers or layouts', () => browser(`
    ${rect(230, 190, 740, 360, C.white, 9, '#D5D8DC')}${text(270, 236, 'Display Conditions', 24, C.ink, 800)}${text(270, 269, 'Where do you want to display your template?', 15, '#647177')}
    ${rect(270, 304, 660, 62, '#F5F6F7', 6)}${pill(286, 318, 'INCLUDE', C.green, C.ink, 100)}${rect(408, 318, 210, 34, C.white, 4, '#A7AAAD')}${text(425, 341, 'Entire Site', 14, C.ink, 650)}
    ${text(270, 409, 'Example: one header for the entire site', 15, C.ink, 700)}${text(270, 442, 'Use Exclude only for intentional landing pages.', 14, '#647177')}
    ${button(755, 482, 'Save & Close', 175, C.pink)}${arrow(707, 446, 824, 479)}${cursor(883, 508)}`),
  ],
  ['14-publish-preview.svg', '14. Publish, Preview, and Test', 'Save changes, preview logged out, then check every device size', () => editorFrame(`
    ${text(72, 210, 'Ready to publish?', 21, C.ink, 800)}${check(91, 255)}${text(118, 261, 'Links work', 15, C.ink, 650)}${check(91, 299)}${text(118, 305, 'Images have alt text', 15, C.ink, 650)}${check(91, 343)}${text(118, 349, 'Mobile is checked', 15, C.ink, 650)}${check(91, 387)}${text(118, 393, 'Form is tested', 15, C.ink, 650)}
    ${button(72, 446, 'Publish', 130, C.pink)}${button(218, 446, 'Preview', 130, '#3858E9')}${text(72, 516, 'Then inspect in a private window.', 14, '#657278')}`,
    `${rect(448, 230, 626, 292, C.ink, 4)}${text(480, 286, 'READY TO BUILD?', 15, C.lime, 800)}${text(480, 350, 'LET’S START.', 48, C.white, 900)}${button(480, 390, 'REQUEST A QUOTE', 190, C.lime)}${pill(863, 470, 'Desktop ✓', C.green, C.ink, 120)}${pill(731, 470, 'Tablet ✓', C.cyan, C.ink, 120)}${pill(599, 470, 'Mobile ✓', C.lime, C.ink, 120)}`),
  ],
  ['15-troubleshooting.svg', '15. Troubleshoot Common Problems', 'Check layout, regenerate CSS, clear cache, isolate conflicts', () => `
    ${rect(46, 112, 1108, 510, '#F3F4F4', 15)}
    ${[['Duplicate header', 'Use Canvas or fix Theme Builder conditions', C.red], ['Page stays narrow', 'Choose Elementor Full Width', C.amber], ['Old styling appears', 'Regenerate CSS & Data; clear cache', C.cyan], ['Mobile overflows', 'Inspect width, margin, and position', C.lime], ['Editor will not load', 'Test plugin conflict on staging', C.pink], ['Form does not send', 'Test host mail/SMTP separately', C.green]].map(([name, fix, color], i) => {
      const x = 84 + (i % 2) * 535, y = 158 + Math.floor(i / 2) * 142;
      return `${rect(x, y, 495, 112, C.white, 8, '#D5D8DC')}${circle(x + 38, y + 38, 18, color)}${text(x + 38, y + 45, i + 1, 17, C.ink, 900, 'middle')}${text(x + 70, y + 36, name, 17, C.ink, 800)}${text(x + 70, y + 68, fix, 14, '#5F6B70')}${text(x + 70, y + 92, 'See the checklist below the image.', 12, '#8A9599')}`;
    }).join('')}`,
  ],
  ['16-safe-workflow.svg', '16. Use a Safe Editing Workflow', 'Backup → staging → edit → test → publish → verify', () => `
    ${rect(46, 112, 1108, 510, '#182126', 15)}
    ${[['1', 'BACK UP', 'Files + database'], ['2', 'STAGING', 'Copy of live site'], ['3', 'EDIT', 'Build in Elementor'], ['4', 'TEST', 'Desktop + mobile'], ['5', 'PUBLISH', 'Deploy changes'], ['6', 'VERIFY', 'Logged-out check']].map(([n, name, sub], i) => {
      const x = 74 + i * 181, y = 258;
      return `${number(x + 66, y - 54, n)}${rect(x, y, 132, 150, i === 4 ? C.lime : '#263238', 9, i === 4 ? C.lime : '#4A5A61')}${text(x + 66, y + 54, name, 16, i === 4 ? C.ink : C.white, 850, 'middle')}${text(x + 66, y + 86, sub, 12, i === 4 ? '#344044' : '#AEB9BD', 500, 'middle')}${check(x + 66, y + 120, i === 4 ? C.ink : C.green)}${i < 5 ? arrow(x + 136, y + 75, x + 174, y + 75) : ''}`;
    }).join('')}${text(600, 492, 'Repeat for every significant content or design update.', 18, C.white, 650, 'middle')}`,
  ],
];

for (const [filename, title, subtitle, draw] of scenes) {
  writeFileSync(join(outputDir, filename), frame(title, subtitle, draw()), 'utf8');
}

console.log(`Generated ${scenes.length} Elementor guide illustrations in ${outputDir}`);
