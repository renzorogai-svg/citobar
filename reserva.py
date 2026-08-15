from dataclasses import dataclass


@dataclass(frozen=True)
class Cliente:
    nombre: str
    contacto: str


def realizar_reserva(cliente: Cliente, mesa: int, silla: int) -> dict:
    if not cliente.nombre.strip():
        raise ValueError("El nombre del cliente es obligatorio.")
    if not cliente.contacto.strip():
        raise ValueError("El contacto del cliente es obligatorio.")
    if mesa <= 0:
        raise ValueError("La mesa debe ser mayor que cero.")
    if silla <= 0:
        raise ValueError("La silla debe ser mayor que cero.")

    return {
        "cliente": cliente,
        "mesa": mesa,
        "silla": silla,
        "estado": "reservada",
        "mensaje": (
            f"Reserva confirmada para {cliente.nombre} "
            f"(mesa {mesa}, silla {silla})."
        ),
    }


if __name__ == "__main__":
    cliente_demo = Cliente(nombre="Cliente de ejemplo", contacto="+00 0000 0000")
    reserva = realizar_reserva(cliente_demo, mesa=1, silla=1)
    print(reserva["mensaje"])
