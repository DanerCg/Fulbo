import sys
from recomendador import cargar_datos, analizar_rival, recomendar

if __name__ == "__main__":
    rival = sys.argv[1] if len(sys.argv) > 1 else "The Strongest"

    datos = cargar_datos()
    analisis = analizar_rival(datos, rival)
    recomendaciones = recomendar(analisis)

    print("=== ANÁLISIS DEL RIVAL ===")
    for k, v in analisis.items():
        print(f"{k}: {v}")

    print("\n=== RECOMENDACIONES ===")
    for k, lista in recomendaciones.items():
        print(f"{k.upper()}:")
        for r in lista:
            print(f"  - {r}")
