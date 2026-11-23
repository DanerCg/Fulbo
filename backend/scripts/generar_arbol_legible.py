"""
Regenera el árbol de decisiones con MEJOR ESPACIADO entre nodos
para evitar que se amontonen y se vean unos sobre otros.
"""
import os
import pandas as pd
import matplotlib.pyplot as plt
from sklearn.tree import DecisionTreeClassifier, plot_tree
from sklearn.model_selection import train_test_split

DATASET_PATH = os.path.join(os.path.dirname(__file__), "../data/dataset_liga_boliviana_v2.csv")
OUTPUT_DIR   = os.path.join(os.path.dirname(__file__), "../data/graficas")
os.makedirs(OUTPUT_DIR, exist_ok=True)

print(" Cargando dataset...")
df = pd.read_csv(DATASET_PATH)

features = [
    "tiros_totales_visitante", "tiros_a_puerta_visitante",
    "posesion_pct_visitante", "pases_totales_visitante",
    "pases_completados_visitante", "faltas_visitante",
    "tarjetas_amarillas_visitante", "tarjetas_rojas_visitante",
    "fueras_de_juego_visitante", "es_local_visitante", "corners_visitante",
]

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
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42, stratify=y)

print(" Entrenando árbol...")
arbol = DecisionTreeClassifier(max_depth=5, min_samples_split=10, min_samples_leaf=5, random_state=42)
arbol.fit(X_train, y_train)

plt.rcdefaults()

# ── VERSIÓN SIMPLIFICADA (max_depth=3) ──
print(" Versión 1: Árbol simplificado (3 niveles)...")
fig, ax = plt.subplots(figsize=(24, 12), facecolor='white')
arbol_simple = DecisionTreeClassifier(max_depth=3, min_samples_split=10, min_samples_leaf=5, random_state=42)
arbol_simple.fit(X_train, y_train)

plot_tree(
    arbol_simple,
    feature_names=[features_nombres[f] for f in features],
    class_names=arbol_simple.classes_,
    filled=True, rounded=True, fontsize=12,
    ax=ax, impurity=False, proportion=True
)
plt.title('Árbol de Decisiones — Clasificación de Estilos de Juego (vista simplificada)',
          fontsize=18, color='#1a1a1a', pad=20, fontweight='bold')
plt.tight_layout()
plt.savefig(f"{OUTPUT_DIR}/1_arbol_decisiones.png", dpi=150, bbox_inches='tight', facecolor='white')
plt.close()
print(f"    {OUTPUT_DIR}/1_arbol_decisiones.png")

# ── VERSIÓN INTERMEDIA (max_depth=4) — BALANCE ──
print(" Versión 2: Árbol intermedio (4 niveles)...")
fig, ax = plt.subplots(figsize=(30, 14), facecolor='white')
arbol_medio = DecisionTreeClassifier(max_depth=4, min_samples_split=10, min_samples_leaf=5, random_state=42)
arbol_medio.fit(X_train, y_train)

plot_tree(
    arbol_medio,
    feature_names=[features_nombres[f] for f in features],
    class_names=arbol_medio.classes_,
    filled=True, rounded=True, fontsize=11,
    ax=ax, impurity=False, proportion=True
)
plt.title('Árbol de Decisiones (max_depth=4) — Clasificación de Estilos de Juego',
          fontsize=18, color='#1a1a1a', pad=20, fontweight='bold')
plt.tight_layout()
plt.savefig(f"{OUTPUT_DIR}/1a_arbol_decisiones_intermedio.png", dpi=140, bbox_inches='tight', facecolor='white')
plt.close()
print(f"   {OUTPUT_DIR}/1a_arbol_decisiones_intermedio.png")

# ── VERSIÓN COMPLETA (max_depth=5) — MUCHO MÁS ANCHO ──
print("Versión 3: Árbol completo (5 niveles) con espaciado XL...")
# Ancho 50, alto 22 — los nodos ahora tendrán mucho espacio
fig, ax = plt.subplots(figsize=(50, 22), facecolor='white')

plot_tree(
    arbol,
    feature_names=[features_nombres[f] for f in features],
    class_names=arbol.classes_,
    filled=True, rounded=True, fontsize=10,
    ax=ax, impurity=False, proportion=True
)
plt.title('Árbol de Decisiones Completo (max_depth=5) — Clasificación de Estilos de Juego',
          fontsize=24, color='#1a1a1a', pad=30, fontweight='bold')
plt.tight_layout()
plt.savefig(f"{OUTPUT_DIR}/1b_arbol_decisiones_completo.png", dpi=110, bbox_inches='tight', facecolor='white')
plt.close()
print(f"  {OUTPUT_DIR}/1b_arbol_decisiones_completo.png")

print()
print("   • 1_arbol_decisiones.png             → Simplificado (3 niveles) - PRESENTACIÓN")
print("   • 1a_arbol_decisiones_intermedio.png → Intermedio (4 niveles)   - EXPLICACIÓN")
print("   • 1b_arbol_decisiones_completo.png   → Completo (5 niveles)     - DOCUMENTO TÉCNICO")