// popup.js - Fungsi untuk menangani popup grafik

class GrafikPopup {
  constructor() {
    this.initEventListeners();
    this.addPopupStyles();
  }

  initEventListeners() {
    // Event delegation untuk container grafik
    document.addEventListener("click", (e) => {
      const pluContainer = e.target.closest(".plu-container");
      if (pluContainer) {
        this.showPopup(pluContainer);
      }
    });

    // Close popup ketika klik close button atau overlay
    document.addEventListener("click", (e) => {
      if (
        e.target.classList.contains("popup-close") ||
        e.target.classList.contains("popup-overlay")
      ) {
        this.hidePopup();
      }
    });

    // Close popup dengan ESC key
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") {
        this.hidePopup();
      }
    });
  }

  showPopup(pluContainer) {
    // Cek apakah sudah ada popup aktif
    if (document.getElementById("grafikPopup")) {
      return;
    }

    const pluTitle = pluContainer.querySelector(".plu-title").textContent;
    const memberBoxes = pluContainer.querySelectorAll(".member-box");

    // Buat overlay popup
    const popupHTML = `
            <div class="popup-overlay" id="grafikPopup">
                <div class="popup-content">
                    <button class="popup-close">&times;</button>
                    <div class="popup-header">
                        <h3>${pluTitle}</h3>
                    </div>
                    <div class="popup-body">
                        ${this.generatePopupContent(memberBoxes)}
                    </div>
                </div>
            </div>
        `;

    // Tambahkan popup ke body
    document.body.insertAdjacentHTML("beforeend", popupHTML);

    // Render chart di popup
    this.renderPopupCharts(memberBoxes);

    // Tampilkan popup
    setTimeout(() => {
      const popup = document.getElementById("grafikPopup");
      if (popup) {
        popup.style.display = "flex";
        document.body.style.overflow = "hidden"; // Prevent scrolling
      }
    }, 10);
  }

  generatePopupContent(memberBoxes) {
    let content = "";

    memberBoxes.forEach((memberBox, index) => {
      const memberTitle = memberBox.querySelector(".member-title").textContent;

      content += `
                <div class="popup-member-section">
                    <div class="member-title-large">${memberTitle}</div>
                    <div class="popup-chart-container">
                        <canvas id="popupChart${index}"></canvas>
                    </div>
                </div>
            `;
    });

    return content;
  }

  renderPopupCharts(memberBoxes) {
    memberBoxes.forEach((memberBox, index) => {
      const originalCanvas = memberBox.querySelector("canvas");
      const popupCanvas = document.getElementById(`popupChart${index}`);

      if (!originalCanvas || !popupCanvas) {
        console.warn("Canvas tidak ditemukan untuk index:", index);
        return;
      }

      try {
        const originalChart = Chart.getChart(originalCanvas);
        if (!originalChart) {
          console.warn(
            "Chart instance tidak ditemukan untuk canvas:",
            originalCanvas
          );
          return;
        }

        const ctx = popupCanvas.getContext("2d");

        // Clone data chart dengan aman
        const clonedData = {
          labels: [...originalChart.config.data.labels],
          datasets: originalChart.config.data.datasets.map((dataset) => ({
            ...dataset,
            data: [...dataset.data],
          })),
        };

        // Clone options chart
        const clonedOptions = {
          ...originalChart.config.options,
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            ...originalChart.config.options.plugins,
            legend: {
              ...originalChart.config.options.plugins?.legend,
              display: true,
            },
            title: {
              ...originalChart.config.options.plugins?.title,
              display: true,
            },
          },
        };

        // Buat chart baru di popup
        new Chart(ctx, {
          type: originalChart.config.type,
          data: clonedData,
          options: clonedOptions,
        });
      } catch (error) {
        console.error("Error rendering popup chart:", error);
        // Fallback: tampilkan pesan error
        popupCanvas.parentElement.innerHTML = `
                    <div style="padding: 20px; text-align: center; color: #e74c3c;">
                        <p>Gagal memuat grafik</p>
                        <small>${error.message}</small>
                    </div>
                `;
      }
    });
  }

  hidePopup() {
    const popup = document.getElementById("grafikPopup");
    if (popup) {
      popup.style.animation = "popupFadeOut 0.3s ease";

      setTimeout(() => {
        popup.remove();
        document.body.style.overflow = "auto"; // Enable scrolling kembali
      }, 300);
    }
  }

  addPopupStyles() {
    // Cek apakah style sudah ada
    if (document.getElementById("popup-styles")) {
      return;
    }

    const style = document.createElement("style");
    style.id = "popup-styles";
    style.textContent = `
            .popup-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.7);
                z-index: 1000;
                justify-content: center;
                align-items: center;
                animation: popupFadeIn 0.3s ease;
            }

            .popup-content {
                background: white;
                border-radius: 15px;
                padding: 30px;
                max-width: 95%;
                max-height: 90%;
                overflow-y: auto;
                position: relative;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            }

            .popup-close {
                position: absolute;
                top: 15px;
                right: 20px;
                background: none;
                border: none;
                font-size: 2em;
                cursor: pointer;
                color: #7f8c8d;
                z-index: 1001;
            }

            .popup-close:hover {
                color: #e74c3c;
            }

            .popup-header {
                text-align: center;
                margin-bottom: 25px;
                padding-right: 40px;
            }

            .popup-header h3 {
                margin: 0;
                color: #2c3e50;
                font-size: 1.5em;
            }

            .popup-body {
                display: flex;
                flex-wrap: wrap;
                gap: 25px;
                justify-content: center;
            }

            .popup-member-section {
                flex: 1;
                min-width: 350px;
                max-width: 500px;
            }

            .member-title-large {
                font-size: 1.3em;
                font-weight: bold;
                margin-bottom: 20px;
                text-align: center;
                color: #34495e;
                padding: 10px;
                background: #f8f9fa;
                border-radius: 8px;
            }

            .popup-chart-container {
                background: #ecf0f1;
                padding: 20px;
                border-radius: 12px;
                margin-bottom: 20px;
                border: 1px solid #bdc3c7;
            }

            .popup-chart-container canvas {
                width: 100% !important;
                height: 400px !important;
                display: block;
            }

            @keyframes popupFadeIn {
                from {
                    opacity: 0;
                    transform: scale(0.8);
                }
                to {
                    opacity: 1;
                    transform: scale(1);
                }
            }

            @keyframes popupFadeOut {
                from {
                    opacity: 1;
                    transform: scale(1);
                }
                to {
                    opacity: 0;
                    transform: scale(0.8);
                }
            }

            @media (max-width: 768px) {
                .popup-content {
                    padding: 20px;
                    margin: 10px;
                }

                .popup-member-section {
                    min-width: 100%;
                }

                .popup-chart-container canvas {
                    height: 300px !important;
                }
            }

            @media (max-width: 480px) {
                .popup-chart-container canvas {
                    height: 250px !important;
                }
            }
        `;
    document.head.appendChild(style);
  }
}

// Inisialisasi ketika DOM siap
document.addEventListener("DOMContentLoaded", () => {
  new GrafikPopup();
});

// Export untuk modul (opsional)
if (typeof module !== "undefined" && module.exports) {
  module.exports = GrafikPopup;
}
