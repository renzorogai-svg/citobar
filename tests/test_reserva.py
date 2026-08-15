import unittest

from reserva import Cliente, realizar_reserva


class ReservaTests(unittest.TestCase):
    def test_realiza_reserva_con_datos_validos(self):
        cliente = Cliente(nombre="Ana", contacto="+51 999 000 000")
        reserva = realizar_reserva(cliente, mesa=4, silla=2)

        self.assertEqual(reserva["estado"], "reservada")
        self.assertEqual(reserva["mesa"], 4)
        self.assertEqual(reserva["silla"], 2)
        self.assertIn("Ana", reserva["mensaje"])

    def test_falla_si_falta_nombre(self):
        with self.assertRaises(ValueError):
            realizar_reserva(Cliente(nombre=" ", contacto="+51 999"), mesa=1, silla=1)

    def test_falla_si_falta_contacto(self):
        with self.assertRaises(ValueError):
            realizar_reserva(Cliente(nombre="Ana", contacto=" "), mesa=1, silla=1)

    def test_falla_si_mesa_o_silla_no_validas(self):
        cliente = Cliente(nombre="Luis", contacto="+51 888")
        with self.assertRaises(ValueError):
            realizar_reserva(cliente, mesa=0, silla=1)
        with self.assertRaises(ValueError):
            realizar_reserva(cliente, mesa=1, silla=0)


if __name__ == "__main__":
    unittest.main()
