"""
Script para generar gráficas del modelo de Machine Learning
para el sistema FULBO (Liga Boliviana).

Genera 5 gráficas en formato PNG:
1. arbol_decisiones.png - Estructura visual del árbol
2. importancia_features.png - Qué variables pesan más
3. matriz_confusion.png - Precisión por clase
4. distribucion_estilos.png - Distribución de estilos en el dataset
5. accuracy_modelo.png - Train vs Test accuracy

Uso:
    cd C:\\xampp\\htdocs\\fulbo\\backend
    venv\\Scripts\\activate
    python scripts/generar_graficas.py
"""

import os
import pickle
import pandas as pd
import numpy as np
import matplotlib.pyplot as plt
from matplotlib.patches import Patch
from sklearn.tree import DecisionTreeClassifier, plot_tree
from sklearn.model_selection import train_test_split
from sklearn.metrics import accuracy_score, confusion_matrix, ConfusionMatrixDisplay

# ============================================================
# CONFIGURACIÓN
# ============================================================
DATASET_PATH = os.path.join(os.path.dirname(__file__), "../data/dataset_liga_boliviana_v2.csv")
OUTPUT_DIR   = os.path.join(os.path.dirname(__file__), "../data/graficas")

# Crear carpeta de gráficas si no existe
os.makedirs(OUTPUT_DIR, exist_ok=True)

# Estilo oscuro/profesional para las gráficas
plt.style.use('dark_background')

# Colores corporativos
COLOR_PRIMARY   = '#60a5fa'   # azul
COLOR_SECONDARY = '#a78bfa'   # morado
COLOR_SUCCESS   = '#4ade80'   # verde
COLOR_WARNING   = '#facc15'   # amarillo
COLOR_DANGER    = '#f87171'   # rojo
COLOR_BG        = '#0a0a0a'

# Paleta para las 6 clases
PALETA_ESTILOS = ['#60a5fa', '#a78bfa', '#4ade80', '#facc15', '#f87171', '#fb923c']

# ============================================================
# CARGAR DATASET Y ENTRENAR ÁRBOL
# ============================================================
print("📂 Cargando dataset...")
df = pd.read_csv(DATASET_PATH)
print(f"   {len(df)} partidos cargados")

features = [
    "tiros_totales_visitante", "tiros_a_puerta_visitante",
    "posesion_pct_visitante", "pases_totales_visitante",
    "pases_completados_visitante", "faltas_visitante",
    "tarjetas_amarillas_visitante", "tarjetas_rojas_visitante",
    "fueras_de_juego_visitante", "es_local_visitante", "corners_visitante",
]

# Nombres bonitos para las gráficas
features_nombres = {
    "tiros_totales_visitante":      "Tiros totales",
    "tiros_a_puerta_visitante":     "Tiros a puerta",
    "posesion_pct_visitante":       "Posesión %",
    "pases_totales_visitante":      "Pases totales",
    "pases_completados_visitante":  "Pases completados",
    "faltas_visitante":             "Faltas",
    "tarjetas_amarillas_visitante": "Tarjetas amarillas",
    "tarjetas_rojas_visitante":     "Tarjetas rojas",
    "fueras_de_juego_visitante":    "Fueras de juego",
    "es_local_visitante":           "Es local",
    "corners_visitante":            "Corners",
}

X = df[features]
y = df["estilo_visitante"]

X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.2, random_state=42, stratify=y
)

print("🧠 Entrenando árbol de decisiones...")
arbol = DecisionTreeClassifier(
    max_depth=5,
    min_samples_split=10,
    min_samples_leaf=5,
    random_state=42
)
arbol.fit(X_train, y_train)

acc_train = accuracy_score(y_train, arbol.predict(X_train))
acc_test  = accuracy_score(y_test, arbol.predict(X_test))
print(f"   Accuracy entrenamiento: {acc_train:.2%}")
print(f"   Accuracy prueba:        {acc_test:.2%}")
print()

# ============================================================
# GRÁFICA 1 — ÁRBOL DE DECISIONES VISUAL
# ============================================================
print("🎨 Generando gráfica 1: Árbol de decisiones...")

fig, ax = plt.subplots(figsize=(24, 14), facecolor=COLOR_BG)
ax.set_facecolor(COLOR_BG)
plot_tree(
    arbol,
    feature_names=[features_nombres[f] for f in features],
    class_names=arbol.classes_,
    filled=True,
    rounded=True,
    fontsize=8,
    ax=ax,
    impurity=False,
    proportion=True
)
plt.title('Árbol de Decisiones — Clasificación de Estilos de Juego',
          fontsize=18, color='white', pad=20, fontweight='bold')
plt.tight_layout()
plt.savefig(f"{OUTPUT_DIR}/1_arbol_decisiones.png", dpi=120, bbox_inches='tight', facecolor=COLOR_BG)
plt.close()
print(f"   ✅ Guardada en: {OUTPUT_DIR}/1_arbol_decisiones.png")

# ============================================================
# GRÁFICA 2 — IMPORTANCIA DE FEATURES
# ============================================================
print("🎨 Generando gráfica 2: Importancia de features...")

importancias = pd.DataFrame({
    'feature': [features_nombres[f] for f in features],
    'importancia': arbol.feature_importances_
}).sort_values('importancia', ascending=True)

fig, ax = plt.subplots(figsize=(12, 7), facecolor=COLOR_BG)
ax.set_facecolor(COLOR_BG)

# Barras con gradiente de color según importancia
colores = plt.cm.viridis(importancias['importancia'] / importancias['importancia'].max())
bars = ax.barh(importancias['feature'], importancias['importancia'], color=colores, edgecolor='white', linewidth=0.5)

# Etiquetas con porcentaje
for bar, val in zip(bars, importancias['importancia']):
    width = bar.get_width()
    if val > 0:
        ax.text(width + 0.005, bar.get_y() + bar.get_height()/2,
                f'{val*100:.1f}%', ha='left', va='center',
                color='white', fontsize=10, fontweight='600')

ax.set_xlabel('Importancia relativa', color='#a0a09a', fontsize=11)
ax.set_title('Importancia de cada estadística para clasificar el estilo del rival',
             fontsize=14, color='white', pad=15, fontweight='bold')
ax.spines['top'].set_visible(False)
ax.spines['right'].set_visible(False)
ax.spines['left'].set_color('#3a3a3a')
ax.spines['bottom'].set_color('#3a3a3a')
ax.tick_params(colors='#a0a09a')
ax.set_xlim(0, max(importancias['importancia']) * 1.15)

plt.tight_layout()
plt.savefig(f"{OUTPUT_DIR}/2_importancia_features.png", dpi=150, bbox_inches='tight', facecolor=COLOR_BG)
plt.close()
print(f"   ✅ Guardada en: {OUTPUT_DIR}/2_importancia_features.png")

# ============================================================
# GRÁFICA 3 — MATRIZ DE CONFUSIÓN
# ============================================================
print("🎨 Generando gráfica 3: Matriz de confusión...")

y_pred = arbol.predict(X_test)
cm = confusion_matrix(y_test, y_pred, labels=arbol.classes_)

fig, ax = plt.subplots(figsize=(10, 8), facecolor=COLOR_BG)
ax.set_facecolor(COLOR_BG)

disp = ConfusionMatrixDisplay(confusion_matrix=cm, display_labels=arbol.classes_)
disp.plot(ax=ax, cmap='Blues', colorbar=True, values_format='d')

# Estilo oscuro
ax.set_title('Matriz de Confusión — Predicciones vs Realidad',
             fontsize=14, color='white', pad=15, fontweight='bold')
ax.set_xlabel('Estilo predicho por el modelo', color='#a0a09a', fontsize=11)
ax.set_ylabel('Estilo real (etiqueta del dataset)', color='#a0a09a', fontsize=11)
ax.tick_params(colors='#a0a09a')
plt.setp(ax.get_xticklabels(), rotation=45, ha='right')

# Colorear los números
for text in ax.texts:
    text.set_color('white')
    text.set_fontweight('bold')

plt.tight_layout()
plt.savefig(f"{OUTPUT_DIR}/3_matriz_confusion.png", dpi=150, bbox_inches='tight', facecolor=COLOR_BG)
plt.close()
print(f"   ✅ Guardada en: {OUTPUT_DIR}/3_matriz_confusion.png")

# ============================================================
# GRÁFICA 4 — DISTRIBUCIÓN DE ESTILOS EN EL DATASET
# ============================================================
print("🎨 Generando gráfica 4: Distribución de estilos...")

conteo = df['estilo_visitante'].value_counts()

fig, (ax1, ax2) = plt.subplots(1, 2, figsize=(15, 6), facecolor=COLOR_BG)
ax1.set_facecolor(COLOR_BG)
ax2.set_facecolor(COLOR_BG)

# Gráfico de barras
bars = ax1.bar(conteo.index, conteo.values, color=PALETA_ESTILOS[:len(conteo)],
               edgecolor='white', linewidth=0.5)
for bar, val in zip(bars, conteo.values):
    ax1.text(bar.get_x() + bar.get_width()/2, bar.get_height() + 5,
             f'{val}', ha='center', va='bottom', color='white', fontweight='bold', fontsize=11)

ax1.set_title('Cantidad de partidos por estilo de juego',
              fontsize=13, color='white', pad=10, fontweight='bold')
ax1.set_ylabel('Número de partidos', color='#a0a09a', fontsize=11)
ax1.spines['top'].set_visible(False)
ax1.spines['right'].set_visible(False)
ax1.spines['left'].set_color('#3a3a3a')
ax1.spines['bottom'].set_color('#3a3a3a')
ax1.tick_params(colors='#a0a09a')
plt.setp(ax1.get_xticklabels(), rotation=30, ha='right')

# Gráfico de pie
wedges, texts, autotexts = ax2.pie(
    conteo.values,
    labels=conteo.index,
    colors=PALETA_ESTILOS[:len(conteo)],
    autopct='%1.1f%%',
    startangle=90,
    wedgeprops={'edgecolor': COLOR_BG, 'linewidth': 2}
)
for text in texts:
    text.set_color('#f0f0eb')
    text.set_fontsize(10)
for autotext in autotexts:
    autotext.set_color('white')
    autotext.set_fontweight('bold')
    autotext.set_fontsize(10)

ax2.set_title('Proporción de cada estilo en el dataset (720 partidos)',
              fontsize=13, color='white', pad=10, fontweight='bold')

plt.tight_layout()
plt.savefig(f"{OUTPUT_DIR}/4_distribucion_estilos.png", dpi=150, bbox_inches='tight', facecolor=COLOR_BG)
plt.close()
print(f"   ✅ Guardada en: {OUTPUT_DIR}/4_distribucion_estilos.png")

# ============================================================
# GRÁFICA 5 — ACCURACY TRAIN VS TEST
# ============================================================
print("🎨 Generando gráfica 5: Accuracy del modelo...")

# Calcular accuracy con diferentes max_depth para ver curva de aprendizaje
profundidades = range(1, 11)
acc_trains = []
acc_tests  = []

for depth in profundidades:
    arbol_temp = DecisionTreeClassifier(
        max_depth=depth, min_samples_split=10, min_samples_leaf=5, random_state=42
    )
    arbol_temp.fit(X_train, y_train)
    acc_trains.append(accuracy_score(y_train, arbol_temp.predict(X_train)))
    acc_tests.append(accuracy_score(y_test, arbol_temp.predict(X_test)))

fig, (ax1, ax2) = plt.subplots(1, 2, figsize=(15, 6), facecolor=COLOR_BG)
ax1.set_facecolor(COLOR_BG)
ax2.set_facecolor(COLOR_BG)

# Gráfica 1: Comparación accuracy train vs test (barras)
labels = ['Entrenamiento\n(80% datos)', 'Prueba\n(20% datos)', 'Azar\n(con 6 clases)']
valores = [acc_train * 100, acc_test * 100, 16.6]
colores_acc = [COLOR_PRIMARY, COLOR_SUCCESS, COLOR_DANGER]

bars = ax1.bar(labels, valores, color=colores_acc, edgecolor='white', linewidth=0.5, width=0.6)
for bar, val in zip(bars, valores):
    ax1.text(bar.get_x() + bar.get_width()/2, bar.get_height() + 1,
             f'{val:.1f}%', ha='center', va='bottom', color='white', fontweight='bold', fontsize=13)

ax1.set_ylim(0, max(valores) + 15)
ax1.set_ylabel('Accuracy (%)', color='#a0a09a', fontsize=11)
ax1.set_title('Precisión del Modelo',
              fontsize=13, color='white', pad=10, fontweight='bold')
ax1.axhline(y=16.6, color=COLOR_DANGER, linestyle='--', alpha=0.4, label='Azar (16.6%)')
ax1.spines['top'].set_visible(False)
ax1.spines['right'].set_visible(False)
ax1.spines['left'].set_color('#3a3a3a')
ax1.spines['bottom'].set_color('#3a3a3a')
ax1.tick_params(colors='#a0a09a')
ax1.grid(axis='y', linestyle='--', alpha=0.1, color='#3a3a3a')

# Gráfica 2: Curva de aprendizaje (cómo cambia accuracy según profundidad)
ax2.plot(profundidades, [a*100 for a in acc_trains], 'o-', color=COLOR_PRIMARY,
         linewidth=2, markersize=8, label='Entrenamiento', markerfacecolor=COLOR_BG, markeredgewidth=2)
ax2.plot(profundidades, [a*100 for a in acc_tests], 's-', color=COLOR_SUCCESS,
         linewidth=2, markersize=8, label='Prueba', markerfacecolor=COLOR_BG, markeredgewidth=2)
ax2.axhline(y=16.6, color=COLOR_DANGER, linestyle='--', alpha=0.5, linewidth=1.5, label='Azar (16.6%)')

# Marcar el max_depth=5 que usamos
ax2.axvline(x=5, color=COLOR_WARNING, linestyle=':', alpha=0.5, linewidth=1.5)
ax2.text(5.1, 90, 'max_depth=5\n(elegido)', color=COLOR_WARNING, fontsize=9, fontweight='bold')

ax2.set_xlabel('Profundidad máxima del árbol', color='#a0a09a', fontsize=11)
ax2.set_ylabel('Accuracy (%)', color='#a0a09a', fontsize=11)
ax2.set_title('Curva de Aprendizaje — Profundidad vs Accuracy',
              fontsize=13, color='white', pad=10, fontweight='bold')
ax2.legend(facecolor=COLOR_BG, edgecolor='#3a3a3a', labelcolor='white', loc='lower right')
ax2.spines['top'].set_visible(False)
ax2.spines['right'].set_visible(False)
ax2.spines['left'].set_color('#3a3a3a')
ax2.spines['bottom'].set_color('#3a3a3a')
ax2.tick_params(colors='#a0a09a')
ax2.grid(linestyle='--', alpha=0.1, color='#3a3a3a')
ax2.set_xticks(profundidades)
ax2.set_ylim(0, 100)

plt.tight_layout()
plt.savefig(f"{OUTPUT_DIR}/5_accuracy_modelo.png", dpi=150, bbox_inches='tight', facecolor=COLOR_BG)
plt.close()
print(f"   ✅ Guardada en: {OUTPUT_DIR}/5_accuracy_modelo.png")

# ============================================================
# RESUMEN FINAL
# ============================================================
print()
print("=" * 60)
print("🎉 Todas las gráficas generadas correctamente")
print("=" * 60)
print(f"📁 Carpeta: {OUTPUT_DIR}")
print()
print("Archivos generados:")
print("   1. 1_arbol_decisiones.png       — Estructura visual del árbol")
print("   2. 2_importancia_features.png   — Qué variables pesan más")
print("   3. 3_matriz_confusion.png       — Precisión por clase")
print("   4. 4_distribucion_estilos.png   — Distribución del dataset")
print("   5. 5_accuracy_modelo.png        — Train vs Test + curva aprendizaje")
print()
print("✅ Listo para usar en tu defensa")