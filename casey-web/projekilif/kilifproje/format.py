from ultralytics import YOLO

model = YOLO("best-7.pt")
model.export(format="onnx")
